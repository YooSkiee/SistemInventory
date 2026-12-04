<?php

namespace App\Http\Controllers;

use App\Models\{StockOpname, Location, ItemStock, StockMovement, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Location::where('type', 'gudang')->get();
        $selectedWarehouseId = $request->get('warehouse_id', $warehouses->first()?->id);

        $last = StockOpname::orderByDesc('id')->first();
        $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->opname_number)) + 1 : 1;
        $nextOpnameNumber = 'SO-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        // Ambil semua lokasi di bawah gudang terpilih
        $rackIds = Location::where('parent_id', $selectedWarehouseId)->pluck('id');
        $locationIds = Location::whereIn('parent_id', $rackIds)->pluck('id');

        $stocks = ItemStock::with(['item', 'location'])
            ->whereIn('location_id', $locationIds)
            ->get();

        return view('opnames.index', compact('warehouses', 'selectedWarehouseId', 'nextOpnameNumber', 'stocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opname_date' => ['required', 'date'],
            'warehouse_id' => ['required', 'exists:locations,id'],
            'action_type' => ['required', 'in:draf,disesuaikan'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.item_id' => ['required', 'exists:items,id'],
            'rows.*.location_id' => ['required', 'exists:locations,id'],
            'rows.*.system_stock' => ['required', 'integer'],
            'rows.*.physical_stock' => ['required', 'integer', 'min:0'],
            'rows.*.notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request) {
            $last = StockOpname::lockForUpdate()->orderByDesc('id')->first();
            $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->opname_number)) + 1 : 1;
            $soNumber = 'SO-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

            $opname = StockOpname::create([
                'opname_number' => $soNumber,
                'opname_date' => $request->opname_date,
                'warehouse_id' => $request->warehouse_id,
                'status' => $request->action_type,
                'user_id' => auth()->id(),
            ]);

            foreach ($request->rows as $r) {
                $diff = (int) $r['physical_stock'] - (int) $r['system_stock'];

                $opname->items()->create([
                    'item_id' => $r['item_id'],
                    'location_id' => $r['location_id'],
                    'system_stock' => $r['system_stock'],
                    'physical_stock' => $r['physical_stock'],
                    'difference' => $diff,
                    'notes' => $r['notes'] ?? null,
                ]);

                // Jika tombol "Sesuaikan Stok" ditekan, update item_stocks & catat mutasi
                if ($request->action_type === 'disesuaikan' && $diff !== 0) {
                    ItemStock::where('item_id', $r['item_id'])
                        ->where('location_id', $r['location_id'])
                        ->update(['quantity' => $r['physical_stock']]);

                    $totalBalance = ItemStock::where('item_id', $r['item_id'])->sum('quantity');

                    StockMovement::create([
                        'item_id' => $r['item_id'],
                        'location_id' => $r['location_id'],
                        'type' => 'opname',
                        'qty_in' => $diff > 0 ? $diff : 0,
                        'qty_out' => $diff < 0 ? abs($diff) : 0,
                        'balance' => $totalBalance,
                        'reference_number' => $soNumber,
                        'description' => 'Penyesuaian Stock Opname' . ($r['notes'] ? " ({$r['notes']})" : ''),
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            if ($request->action_type === 'disesuaikan') {
                AuditLog::record('Sesuaikan', 'Stock Opname', "Penyesuaian stok {$soNumber}", null, $opname->toArray());
            }
        });

        $msg = $request->action_type === 'draf' ? 'Stock opname disimpan sebagai draf.' : 'Stok berhasil disesuaikan dan tercatat di Audit Log.';
        return back()->with('success', $msg);
    }
}