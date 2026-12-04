<?php

namespace App\Http\Controllers;

use App\Models\{Item, Category, Location, StockMovement};
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'tersedia');
        $query = Item::with(['category', 'unit', 'defaultLocation.parent.parent'])
            ->withSum('stocks as total_stock', 'quantity');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('code', 'like', "%$s%")->orWhere('name', 'like', "%$s%"));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->orderBy('code')->get();

        if ($tab === 'minimum') {
            $items = $items->filter(fn ($i) => ($i->total_stock ?? 0) <= $i->min_stock)->values();
        }

        $selectedItemId = $request->get('item_id', $items->first()?->id);
        $selectedItem = Item::find($selectedItemId);
        $movements = $selectedItem
            ? StockMovement::where('item_id', $selectedItem->id)->orderBy('id')->get()
            : collect();

        $categories = Category::orderBy('name')->get();
        $warehouses = Location::where('type', 'gudang')->get();

        return view('stocks.index', compact('items', 'tab', 'selectedItem', 'movements', 'categories', 'warehouses'));
    }

    public function export()
    {
        $items = Item::with(['category', 'unit'])->withSum('stocks as total_stock', 'quantity')->get();
        $csv = "Kode,Nama Barang,Kategori,Satuan,Stok,Stok Minimum,Status\n";
        foreach ($items as $i) {
            $stok = $i->total_stock ?? 0;
            $status = $stok <= $i->min_stock ? 'MINIMUM' : 'Aman';
            $csv .= "\"{$i->code}\",\"{$i->name}\",\"{$i->category->code}\",\"{$i->unit->abbreviation}\",{$stok},{$i->min_stock},{$status}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="manajemen-stok-' . date('Ymd') . '.csv"',
        ]);
    }
}