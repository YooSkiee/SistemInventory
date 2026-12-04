<?php

namespace App\Http\Controllers;

use App\Models\{IncomingTransaction, Supplier, Item, Location, ItemStock, StockMovement, Notification, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomingTransactionController extends Controller
{
    public function index()
    {
        $last = IncomingTransaction::orderByDesc('id')->first();
        $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->transaction_number)) + 1 : 1;
        $nextTrxNumber = 'BM-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $suppliers = Supplier::orderBy('name')->get();
        $items = Item::with('unit')->orderBy('code')->get();
        $locations = Location::where('type', 'lokasi')->with('parent.parent')->get();
        $transactions = IncomingTransaction::with(['supplier', 'user'])->withCount('items')->latest()->paginate(10);

        return view('incoming.index', compact('nextTrxNumber', 'suppliers', 'items', 'locations', 'transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaction_date' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'reference_doc' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
            'action_type' => ['required', 'in:draf,selesai'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.location_id' => ['required', 'exists:locations,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request) {
            $last = IncomingTransaction::lockForUpdate()->orderByDesc('id')->first();
            $nextNum = $last ? ((int) preg_replace('/\D/', '', $last->transaction_number)) + 1 : 1;
            $trxNumber = 'BM-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

            $trx = IncomingTransaction::create([
                'transaction_number' => $trxNumber,
                'transaction_date' => $request->transaction_date,
                'supplier_id' => $request->supplier_id,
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

                // Hanya update stok & kartu stok jika status 'selesai' (bukan draf)
                if ($request->action_type === 'selesai') {
                    $stock = ItemStock::firstOrCreate(
                        ['item_id' => $row['item_id'], 'location_id' => $row['location_id']],
                        ['quantity' => 0]
                    );
                    $stock->increment('quantity', $row['quantity']);

                    $totalBalance = ItemStock::where('item_id', $row['item_id'])->sum('quantity');

                    StockMovement::create([
                        'item_id' => $row['item_id'],
                        'location_id' => $row['location_id'],
                        'type' => 'masuk',
                        'qty_in' => $row['quantity'],
                        'qty_out' => 0,
                        'balance' => $totalBalance,
                        'reference_number' => $trxNumber,
                        'description' => 'Barang masuk dari ' . $trx->supplier->name,
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            if ($request->action_type === 'selesai') {
                Notification::create([
                    'type' => 'transaksi',
                    'title' => "Barang masuk {$trxNumber} disimpan oleh " . auth()->user()->name,
                    'message' => "Transaksi barang masuk dari {$trx->supplier->name} sejumlah " . count($request->items) . " item.",
                    'link' => route('incoming.index'),
                ]);

                AuditLog::record('Tambah', 'Barang Masuk', "Membuat transaksi {$trxNumber}", null, $trx->toArray());
            }
        });

        $msg = $request->action_type === 'draf' ? 'Transaksi disimpan sebagai draf.' : 'Transaksi barang masuk berhasil disimpan & stok diperbarui.';
        return back()->with('success', $msg);
    }

    public function show(IncomingTransaction $incoming)
    {
        $incoming->load(['supplier', 'user', 'items.item.unit', 'items.location']);
        return view('incoming.show', compact('incoming'));
    }

    public function print(IncomingTransaction $incoming)
    {
        $incoming->load(['supplier', 'user', 'items.item.unit', 'items.location']);
        return view('incoming.print', compact('incoming'));
    }
}