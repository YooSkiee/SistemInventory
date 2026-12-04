@extends('layouts.app')
@section('title', 'Stock Opname - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Stock Opname</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Stok > Stock Opname</p>
</div>

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
    <h2 class="text-sm font-bold text-slate-900 mb-4">Informasi Opname</h2>

    <form method="GET" action="{{ route('opnames.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Opname</label>
            <input type="text" value="{{ $nextOpnameNumber }}" readonly class="w-full rounded-lg border-slate-300 bg-slate-50 text-xs font-semibold">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
            <input type="date" value="{{ date('Y-m-d') }}" readonly class="w-full rounded-lg border-slate-300 bg-slate-50 text-xs">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Gudang</label>
            <select name="warehouse_id" onchange="this.form.submit()" class="w-full rounded-lg border-slate-300 text-xs">
                @foreach($warehouses as $w)
                    <option value="{{ $w->id }}" {{ $selectedWarehouseId == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Petugas</label>
            <input type="text" value="{{ auth()->user()->name }}" readonly class="w-full rounded-lg border-slate-300 bg-slate-50 text-xs">
        </div>
    </form>

    <form method="POST" action="{{ route('opnames.store') }}">
        @csrf
        <input type="hidden" name="opname_date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="warehouse_id" value="{{ $selectedWarehouseId }}">

        <div class="overflow-x-auto border border-slate-200 rounded-lg mb-4">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Lokasi</th>
                        <th class="py-2.5 px-3 font-semibold text-right">Stok Sistem</th>
                        <th class="py-2.5 px-3 font-semibold w-28">Stok Fisik</th>
                        <th class="py-2.5 px-3 font-semibold text-right">Selisih</th>
                        <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($stocks as $idx => $st)
                        <tr>
                            <td class="py-2.5 px-3 font-semibold">{{ $st->item->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $st->item->name }}</td>
                            <td class="py-2.5 px-3">{{ $st->location->code }}</td>
                            <td class="py-2.5 px-3 text-right font-semibold">{{ $st->quantity }}</td>
                            <td class="py-2.5 px-3">
                                <input type="hidden" name="rows[{{ $idx }}][item_id]" value="{{ $st->item_id }}">
                                <input type="hidden" name="rows[{{ $idx }}][location_id]" value="{{ $st->location_id }}">
                                <input type="hidden" name="rows[{{ $idx }}][system_stock]" value="{{ $st->quantity }}">
                                <input type="number" name="rows[{{ $idx }}][physical_stock]" value="{{ $st->quantity }}" min="0"
                                    oninput="calcDiff(this, {{ $st->quantity }})"
                                    class="w-full rounded-lg border-slate-300 text-xs text-right">
                            </td>
                            <td class="py-2.5 px-3 text-right font-bold diff-cell text-slate-600">0</td>
                            <td class="py-2.5 px-3">
                                <input type="text" name="rows[{{ $idx }}][notes]" placeholder="Catatan selisih..." class="w-full rounded-lg border-slate-300 text-xs">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between pt-2">
            <button type="submit" name="action_type" value="draf" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Simpan Draf</button>

            <div class="flex gap-2">
                <button type="reset" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Batalkan</button>
                <button type="submit" name="action_type" value="disesuaikan" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Sesuaikan Stok</button>
            </div>
        </div>
    </form>
</div>

<script>
    function calcDiff(input, sysQty) {
        const phys = parseInt(input.value || 0);
        const diff = phys - sysQty;
        const cell = input.closest('tr').querySelector('.diff-cell');
        cell.innerText = diff > 0 ? '+' + diff : diff;
        cell.className = 'py-2.5 px-3 text-right font-bold diff-cell ' + (diff < 0 ? 'text-red-600' : (diff > 0 ? 'text-emerald-600' : 'text-slate-600'));
    }
</script>
@endsection