<?php

namespace App\Http\Controllers;

use App\Models\{OutgoingTransaction, Item, Location, ItemStock, StockMovement, Notification, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OutgoingTransactionController extends Controller
{
    public function index()
    {
        $last = OutgoingTransaction::orderByDesc('id')->first();
        $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->transaction_number)) + 1 : 1;
        $nextTrxNumber = 'BK-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $items = Item::with('unit')->withSum('stocks as total_stock', 'quantity')->orderBy('code')->get();
        $locations = Location::where('type', 'lokasi')->with('parent.parent')->get();
        $transactions = OutgoingTransaction::with('user')->withCount('items')->latest()->paginate(10);

        return view('outgoing.index', compact('nextTrxNumber', 'items', 'locations', 'transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaction_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:100'],
            'reference_doc' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'action_type' => ['required', 'in:draf,selesai'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.location_id' => ['required', 'exists:locations,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request) {
            $last = OutgoingTransaction::lockForUpdate()->orderByDesc('id')->first();
            $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->transaction_number)) + 1 : 1;
            $trxNumber = 'BK-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

            // Validasi ketersediaan stok per barang & lokasi (Activity Diagram 10)
            if ($request->action_type === 'selesai') {
                foreach ($request->items as $row) {
                    $stock = ItemStock::where('item_id', $row['item_id'])
                        ->where('location_id', $row['location_id'])
                        ->lockForUpdate()
                        ->first();

                    $available = $stock ? $stock->quantity : 0;
                    if ($available < $row['quantity']) {
                        $itemObj = Item::find($row['item_id']);
                        throw ValidationException::withMessages([
                            'items' => "Stok {$itemObj->name} pada lokasi terpilih tidak cukup (tersedia: {$available}).",
                        ]);
                    }
                }
            }

            $trx = OutgoingTransaction::create([
                'transaction_number' => $trxNumber,
                'transaction_date' => $request->transaction_date,
                'destination' => $request->destination,
                'reference_doc' => $request->reference_doc,
                'notes' => $request->notes,
                'status' => $request->action_type,
                'user_id' => auth()->id(),
            ]);

            foreach ($request->items as $row) {
                $trx->items()->create([
                    'item_id' => $row['item_id'],
                    'location_id' => $row['location_id'],
                    'quantity' => $row['quantity'],
                ]);

                if ($request->action_type === 'selesai') {
                    $stock = ItemStock::where('item_id', $row['item_id'])
                        ->where('location_id', $row['location_id'])
                        ->first();
                    $stock->decrement('quantity', $row['quantity']);

                    $totalBalance = ItemStock::where('item_id', $row['item_id'])->sum('quantity');
                    $itemModel = Item::find($row['item_id']);

                    StockMovement::create([
                        'item_id' => $row['item_id'],
                        'location_id' => $row['location_id'],
                        'type' => 'keluar',
                        'qty_in' => 0,
                        'qty_out' => $row['quantity'],
                        'balance' => $totalBalance,
                        'reference_number' => $trxNumber,
                        'description' => 'Barang keluar - ' . $request->destination,
                        'user_id' => auth()->id(),
                    ]);

                    // Cek stok <= minimum (Activity Diagram 10)
                    if ($totalBalance <= $itemModel->min_stock) {
                        Notification::create([
                            'type' => 'stok_minimum',
                            'title' => "Stok minimum: {$itemModel->name} tersisa {$totalBalance} (min {$itemModel->min_stock})",
                            'message' => "Segera rencanakan restock untuk {$itemModel->code} - {$itemModel->name}.",
                            'link' => route('incoming.index'),
                        ]);
                    }
                }
            }

            if ($request->action_type === 'selesai') {
                Notification::create([
                    'type' => 'transaksi',
                    'title' => "Barang keluar {$trxNumber} disimpan oleh " . auth()->user()->name,
                    'message' => "Pengeluaran barang untuk tujuan {$request->destination}.",
                    'link' => route('outgoing.index'),
                ]);

                AuditLog::record('Tambah', 'Barang Keluar', "Membuat transaksi {$trxNumber}", null, $trx->toArray());
            }
        });

        $msg = $request->action_type === 'draf' ? 'Transaksi keluar disimpan sebagai draf.' : 'Transaksi barang keluar berhasil disimpan.';
        return back()->with('success', $msg);
    }

    public function print(OutgoingTransaction $outgoing)
    {
        $outgoing->load(['user', 'items.item.unit', 'items.location']);
        return view('outgoing.print', compact('outgoing'));
    }
}