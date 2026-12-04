<?php

namespace App\Http\Controllers;

use App\Models\{Supplier, AuditLog};
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('incomingTransactions');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%")->orWhere('city', 'like', "%$s%");
        }
        $suppliers = $query->orderBy('code')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
        ]);

        $last = Supplier::orderByDesc('id')->first();
        $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->code)) + 1 : 1;
        $data['code'] = 'SUP-' . str_pad($nextNum, 2, '0', STR_PAD_LEFT);

        $sup = Supplier::create($data);
        AuditLog::record('Tambah', 'Supplier', "Menambahkan supplier {$sup->code} - {$sup->name}", null, $sup->toArray());

        return back()->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
        ]);

        $old = $supplier->toArray();
        $supplier->update($data);
        AuditLog::record('Ubah', 'Supplier', "Mengubah supplier {$supplier->code}", $old, $supplier->fresh()->toArray());

        return back()->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        // Validasi Activity Diagram 7: punya riwayat barang masuk tidak boleh dihapus
        if ($supplier->incomingTransactions()->exists()) {
            return back()->with('error', 'Supplier memiliki riwayat transaksi barang masuk dan tidak dapat dihapus.');
        }

        $old = $supplier->toArray();
        $supplier->delete();
        AuditLog::record('Hapus', 'Supplier', "Menghapus supplier {$old['code']}", $old, null);

        return back()->with('success', 'Data supplier berhasil dihapus.');
    }
}