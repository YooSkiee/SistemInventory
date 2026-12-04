@extends('layouts.app')
@section('title', 'Manajemen Pengguna - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Manajemen Pengguna</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Pengguna</p>
</div>

<!-- Filter & Action Bar -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs mb-5">
    <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..."
                class="rounded-lg border-slate-300 text-xs w-56 focus:border-blue-600 focus:ring-blue-600">
            <select name="role_id" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs focus:border-blue-600 focus:ring-blue-600">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cari</button>
        </div>

        <button type="button" onclick="resetUserForm()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">
            + Tambah Pengguna
        </button>
    </form>

    <!-- Tabel Pengguna -->
    <div class="overflow-x-auto mt-4">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">No</th>
                    <th class="py-2.5 px-3 font-semibold">Nama</th>
                    <th class="py-2.5 px-3 font-semibold">Username</th>
                    <th class="py-2.5 px-3 font-semibold">Email</th>
                    <th class="py-2.5 px-3 font-semibold">Role</th>
                    <th class="py-2.5 px-3 font-semibold">Status</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $index => $u)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 text-slate-600">{{ $index + 1 }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900">{{ $u->name }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $u->username }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $u->email }}</td>
                        <td class="py-2.5 px-3 text-slate-700">{{ $u->role->name ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-semibold {{ $u->status === 'aktif' ? 'text-emerald-600' : 'text-slate-400' }}">
                            {{ ucfirst($u->status) }}
                        </td>
                        <td class="py-2.5 px-3 space-x-2">
                            <button type="button"
                                onclick='editUser(@json($u))'
                                class="text-blue-600 hover:underline font-medium">[Ubah]</button>
                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-medium">[Hapus]</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Grid Bawah: Pengaturan Hak Akses (Kiri) & Form Tambah/Ubah (Kanan) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <!-- Pengaturan Hak Akses (Menu 3b) -->
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-slate-900">Pengaturan Hak Akses (Role: {{ $selectedRole->name ?? '-' }})</h2>
            <form method="GET" action="{{ route('users.index') }}">
                <select name="permission_role_id" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs">
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ ($selectedRole && $selectedRole->id === $r->id) ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <form method="POST" action="{{ route('users.permissions') }}">
            @csrf
            <input type="hidden" name="role_id" value="{{ $selectedRole->id ?? '' }}">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                            <th class="py-2.5 px-3 font-semibold">Modul</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Lihat</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Tambah</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Ubah</th>
                            <th class="py-2.5 px-3 font-semibold text-center">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($modules as $key => $label)
                            @php
                                $perm = $permissionsMap->get($key);
                                $isAdmin = $selectedRole && $selectedRole->name === 'Admin';
                            @endphp
                            <tr>
                                <td class="py-2.5 px-3 font-medium text-slate-800">{{ $label }}</td>
                                @foreach(['view', 'create', 'update', 'delete'] as $act)
                                    @php $checked = $isAdmin || ($perm && $perm->{'can_'.$act}); @endphp
                                    <td class="py-2.5 px-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $key }}][{{ $act }}]" value="1"
                                            {{ $checked ? 'checked' : '' }} {{ $isAdmin ? 'disabled' : '' }}
                                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">
                    Simpan Hak Akses
                </button>
            </div>
        </form>
    </div>

    <!-- Form Tambah / Ubah Pengguna -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 id="userFormTitle" class="text-sm font-bold text-slate-900 mb-4">Form Tambah / Ubah Pengguna</h2>

        <form id="userForm" method="POST" action="{{ route('users.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="userFormMethod" value="POST">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="u_name" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" id="u_username" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="u_email" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                <select name="role_id" id="u_role_id" required class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Pilih role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" id="u_status" class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi <span class="text-slate-400 font-normal">(opsional saat ubah)</span></label>
                <input type="password" name="password" id="u_password" placeholder="Default: password123" class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Simpan</button>
                <button type="button" onclick="resetUserForm()" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold hover:bg-slate-50">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editUser(user) {
        document.getElementById('userFormTitle').innerText = 'Ubah Pengguna: ' + user.name;
        document.getElementById('userForm').action = '/users/' + user.id;
        document.getElementById('userFormMethod').value = 'PUT';
        document.getElementById('u_name').value = user.name;
        document.getElementById('u_username').value = user.username;
        document.getElementById('u_email').value = user.email;
        document.getElementById('u_role_id').value = user.role_id;
        document.getElementById('u_status').value = user.status;
        document.getElementById('u_password').value = '';
    }

    function resetUserForm() {
        document.getElementById('userFormTitle').innerText = 'Form Tambah / Ubah Pengguna';
        document.getElementById('userForm').action = "{{ route('users.store') }}";
        document.getElementById('userFormMethod').value = 'POST';
        document.getElementById('userForm').reset();
    }
</script>
@endsection