<?php

namespace App\Http\Controllers;

use App\Models\{Item, IncomingTransactionItem, OutgoingTransactionItem, StockMovement};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // 1. Kartu KPI
        $totalItems = Item::count();
        $incomingThisMonth = IncomingTransactionItem::whereHas('transaction', function ($q) use ($now) {
            $q->where('status', 'selesai')
              ->whereMonth('transaction_date', $now->month)
              ->whereYear('transaction_date', $now->year);
        })->sum('quantity');

        $outgoingThisMonth = OutgoingTransactionItem::whereHas('transaction', function ($q) use ($now) {
            $q->where('status', 'selesai')
              ->whereMonth('transaction_date', $now->month)
              ->whereYear('transaction_date', $now->year);
        })->sum('quantity');

        // 2. Daftar Barang Stok Minimum
        $allItems = Item::withSum('stocks as total_stock', 'quantity')->get();
        $minStockItems = $allItems->filter(function ($item) {
            return ($item->total_stock ?? 0) <= $item->min_stock;
        })->values();

        $minStockCount = $minStockItems->count();

        // 3. Data Grafik 6 Bulan Terakhir (Masuk vs Keluar)
        $chartLabels = [];
        $chartIn = [];
        $chartOut = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->translatedFormat('M');

            $in = IncomingTransactionItem::whereHas('transaction', function ($q) use ($date) {
                $q->where('status', 'selesai')
                  ->whereMonth('transaction_date', $date->month)
                  ->whereYear('transaction_date', $date->year);
            })->sum('quantity');

            $out = OutgoingTransactionItem::whereHas('transaction', function ($q) use ($date) {
                $q->where('status', 'selesai')
                  ->whereMonth('transaction_date', $date->month)
                  ->whereYear('transaction_date', $date->year);
            })->sum('quantity');

            $chartIn[] = (int) $in;
            $chartOut[] = (int) $out;
        }

        // 4. Transaksi Terakhir (dari mutasi stok masuk & keluar)
        $recentMovements = StockMovement::with(['item.unit', 'user'])
            ->whereIn('type', ['masuk', 'keluar'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'incomingThisMonth',
            'outgoingThisMonth',
            'minStockCount',
            'minStockItems',
            'chartLabels',
            'chartIn',
            'chartOut',
            'recentMovements'
        ));
    }
}