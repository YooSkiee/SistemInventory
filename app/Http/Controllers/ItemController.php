<?php

namespace App\Http\Controllers;

use App\Models\{Item, Category, Unit, Location, AuditLog, IncomingTransactionItem, OutgoingTransactionItem};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'unit', 'defaultLocation'])
            ->withSum('stocks as total_stock', 'quantity');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('code', 'like', "%$s%")->orWhere('name', 'like', "%$s%"));
        }

        $items = $query->orderBy('code')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $locations = Location::where('type', 'lokasi')->with('parent.parent')->get();

        // Generate kode otomatis BRG-00X
        $lastItem = Item::orderByDesc('id')->first();
        $nextNum = $lastItem ? ((int) preg_replace('/\D/', '', $lastItem->code)) + 1 : 1;
        $nextCode = 'BRG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('items.index', compact('items', 'categories', 'units', 'locations', 'nextCode'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'default_location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $item = Item::create($data);

        AuditLog::record('Tambah', 'Master Barang', "Menambahkan barang {$item->code} - {$item->name}", null, $item->toArray());

        return back()->with('success', 'Data barang berhasil disimpan.');
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('items', 'code')->ignore($item->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'default_location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $old = $item->toArray();
        $item->update($data);

        AuditLog::record('Ubah', 'Master Barang', "Mengubah barang {$item->code} - {$item->name}", $old, $item->fresh()->toArray());

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        // Validasi Activity Diagram 4: Cek keterkaitan data (dipakai transaksi / stok)
        $isUsed = IncomingTransactionItem::where('item_id', $item->id)->exists()
            || OutgoingTransactionItem::where('item_id', $item->id)->exists()
            || $item->stocks()->where('quantity', '>', 0)->exists();

        if ($isUsed) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih memiliki stok atau riwayat transaksi.');
        }

        $old = $item->toArray();
        $item->delete();

        AuditLog::record('Hapus', 'Master Barang', "Menghapus barang {$old['code']} - {$old['name']}", $old, null);

        return back()->with('success', 'Data barang berhasil dihapus.');
    }
}