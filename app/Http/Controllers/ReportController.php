<?php

namespace App\Http\Controllers;

use App\Models\{Item, Category, Location, StockMovement};
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'stok');
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));
        $categoryId = $request->get('category_id');

        $query = Item::with(['category', 'unit'])->withSum('stocks as current_stock', 'quantity');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        $items = $query->orderBy('code')->get();

        // Hitung stok awal, masuk, keluar per barang pada periode filter
        $rows = $items->map(function ($item) use ($from, $to) {
            $in = StockMovement::where('item_id', $item->id)
                ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->sum('qty_in');

            $out = StockMovement::where('item_id', $item->id)
                ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
                ->sum('qty_out');

            $akhir = (int) ($item->current_stock ?? 0);
            $awal = $akhir - (int) $in + (int) $out;

            return (object) [
                'code' => $item->code,
                'name' => $item->name,
                'min_stock' => $item->min_stock,
                'awal' => $awal,
                'masuk' => (int) $in,
                'keluar' => (int) $out,
                'akhir' => $akhir,
            ];
        });

        if ($type === 'minimum') {
            $rows = $rows->filter(fn ($r) => $r->akhir <= $r->min_stock)->values();
        }

        $categories = Category::orderBy('name')->get();
        $warehouses = Location::where('type', 'gudang')->get();

        return view('reports.index', compact('rows', 'type', 'from', 'to', 'categories', 'warehouses'));
    }

    public function exportExcel(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to = $request->get('to', now()->format('Y-m-d'));

        $items = Item::withSum('stocks as current_stock', 'quantity')->orderBy('code')->get();
        $csv = "No,Kode,Nama Barang,Stok Awal,Masuk,Keluar,Stok Akhir\n";

        foreach ($items as $idx => $item) {
            $in = (int) StockMovement::where('item_id', $item->id)->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->sum('qty_in');
            $out = (int) StockMovement::where('item_id', $item->id)->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])->sum('qty_out');
            $akhir = (int) ($item->current_stock ?? 0);
            $awal = $akhir - $in + $out;

            $csv .= ($idx + 1) . ",\"{$item->code}\",\"{$item->name}\",{$awal},{$in},{$out},{$akhir}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="laporan-stok-' . $from . '-sd-' . $to . '.csv"',
        ]);
    }

    public function exportPdf(Request $request)
    {
        // Menggunakan tampilan cetak bersih (Print-to-PDF browser) tanpa perlu dependensi tambahan
        return $this->index($request)->with('autoPrint', true);
    }
}