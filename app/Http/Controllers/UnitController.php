<?php

namespace App\Http\Controllers;

use App\Models\{Unit, AuditLog};
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::withCount('items');
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")->orWhere('abbreviation', 'like', "%{$request->search}%");
        }
        $units = $query->orderBy('id')->get();
        return view('units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:units,name'],
            'abbreviation' => ['required', 'string', 'max:20', 'unique:units,abbreviation'],
        ]);
        $unit = Unit::create($data);
        AuditLog::record('Tambah', 'Satuan', "Menambahkan satuan {$unit->name}", null, $unit->toArray());
        return back()->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function update(Request $request, Unit $unit)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', "unique:units,name,{$unit->id}"],
            'abbreviation' => ['required', 'string', 'max:20', "unique:units,abbreviation,{$unit->id}"],
        ]);
        $old = $unit->toArray();
        $unit->update($data);
        AuditLog::record('Ubah', 'Satuan', "Mengubah satuan {$unit->name}", $old, $unit->fresh()->toArray());
        return back()->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        // Validasi Activity Diagram 6: satuan yang sudah dipakai barang tidak dapat dihapus
        if ($unit->items()->exists()) {
            return back()->with('error', 'Satuan sudah dipakai oleh data barang dan tidak dapat dihapus.');
        }
        $old = $unit->toArray();
        $unit->delete();
        AuditLog::record('Hapus', 'Satuan', "Menghapus satuan {$old['name']}", $old, null);
        return back()->with('success', 'Satuan berhasil dihapus.');
    }
}