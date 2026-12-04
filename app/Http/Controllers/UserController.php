<?php

namespace App\Http\Controllers;

use App\Models\{User, Role, RolePermission, AuditLog, IncomingTransaction, OutgoingTransaction};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%$s%")
                ->orWhere('username', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%"));
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->orderBy('id')->get();
        $roles = Role::all();

        $selectedRoleId = $request->get('permission_role_id', $roles->where('name', 'Staf Gudang')->first()?->id ?? $roles->first()?->id);
        $selectedRole = Role::with('permissions')->find($selectedRoleId);

        $modules = [
            'master_barang' => 'Master Data Barang',
            'transaksi_masuk' => 'Transaksi Masuk',
            'transaksi_keluar' => 'Transaksi Keluar',
            'stock_opname' => 'Stock Opname',
            'pengguna' => 'Pengguna',
        ];

        $permissionsMap = $selectedRole ? $selectedRole->permissions->keyBy('module') : collect();

        return view('users.index', compact('users', 'roles', 'selectedRole', 'modules', 'permissionsMap'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['nullable', 'in:aktif,nonaktif'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'status' => $data['status'] ?? 'aktif',
            'password' => Hash::make($data['password'] ?: 'password123'),
        ]);

        AuditLog::record('Tambah', 'Pengguna', "Menambahkan pengguna {$user->name} ({$user->username})", null, $user->only(['name', 'username', 'email', 'role_id', 'status']));

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', 'exists:roles,id'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $old = $user->only(['name', 'username', 'email', 'role_id', 'status']);

        $updateData = [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'status' => $data['status'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        AuditLog::record('Ubah', 'Pengguna', "Mengubah data pengguna {$user->name}", $old, $user->only(['name', 'username', 'email', 'role_id', 'status']));

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Validasi Activity Diagram 3: tidak boleh hapus user yang sedang login atau punya riwayat
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang login.');
        }

        $hasHistory = IncomingTransaction::where('user_id', $user->id)->exists()
            || OutgoingTransaction::where('user_id', $user->id)->exists();

        if ($hasHistory) {
            return back()->with('error', 'Pengguna memiliki riwayat transaksi, ubah status menjadi Nonaktif saja.');
        }

        $old = $user->only(['name', 'username', 'email']);
        $user->delete();

        AuditLog::record('Hapus', 'Pengguna', "Menghapus pengguna {$old['name']}", $old, null);

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function updatePermissions(Request $request)
    {
        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'permissions' => ['nullable', 'array'],
        ]);

        $role = Role::findOrFail($request->role_id);

        // Validasi Activity Diagram 3b: Admin tidak boleh kehilangan hak kelola
        if ($role->name === 'Admin') {
            return back()->with('error', 'Hak akses penuh untuk role Admin bersifat permanen dan tidak boleh dikurangi.');
        }

        $modules = ['master_barang', 'transaksi_masuk', 'transaksi_keluar', 'stock_opname', 'pengguna'];
        $inputPerms = $request->input('permissions', []);

        foreach ($modules as $mod) {
            RolePermission::updateOrCreate(
                ['role_id' => $role->id, 'module' => $mod],
                [
                    'can_view' => isset($inputPerms[$mod]['view']),
                    'can_create' => isset($inputPerms[$mod]['create']),
                    'can_update' => isset($inputPerms[$mod]['update']),
                    'can_delete' => isset($inputPerms[$mod]['delete']),
                ]
            );
        }

        AuditLog::record('Ubah', 'Hak Akses', "Memperbarui matriks hak akses untuk role {$role->name}");

        return back()->with('success', "Hak akses role {$role->name} berhasil disimpan.");
    }
}