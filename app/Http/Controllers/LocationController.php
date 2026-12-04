<?php

namespace App\Http\Controllers;

use App\Models\{Location, ItemStock, AuditLog};
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Location::where('type', 'gudang')->with('children.children')->get();
        $parents = Location::whereIn('type', ['gudang', 'rak'])->orderBy('name')->get();

        $selectedLocId = $request->get('selected');
        $selectedLocation = $selectedLocId ? Location::find($selectedLocId) : Location::where('type', 'lokasi')->first();

        $locationStocks = collect();
        if ($selectedLocation) {
            $childIds = $selectedLocation->children()->pluck('id')->push($selectedLocation->id);
            $locationStocks = ItemStock::with(['item.unit'])
                ->whereIn('location_id', $childIds)
                ->where('quantity', '>', 0)
                ->get();
        }

        return view('locations.index', compact('warehouses', 'parents', 'selectedLocation', 'locationStocks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:gudang,rak,lokasi'],
            'parent_id' => ['nullable', 'exists:locations,id'],
            'code' => ['required', 'string', 'max:30', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $loc = Location::create($data);
        AuditLog::record('Tambah', 'Lokasi', "Menambahkan {$loc->type} {$loc->code} - {$loc->name}", null, $loc->toArray());

        return back()->with('success', 'Data lokasi berhasil ditambahkan.');
    }

    public function destroy(Location $location)
    {
        // Validasi Activity Diagram 8: tidak boleh dihapus jika masih berisi stok atau sub-lokasi
        if ($location->children()->exists() || $location->stocks()->where('quantity', '>', 0)->exists()) {
            return back()->with('error', 'Lokasi masih berisi sub-lokasi atau stok barang dan tidak dapat dihapus.');
        }

        $old = $location->toArray();
        $location->delete();
        AuditLog::record('Hapus', 'Lokasi', "Menghapus lokasi {$old['code']}", $old, null);

        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}