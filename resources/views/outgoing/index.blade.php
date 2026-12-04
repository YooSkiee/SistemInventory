@extends('layouts.app')
@section('title', 'Transaksi Barang Keluar - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Transaksi Barang Keluar</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Transaksi > Transaksi Barang Keluar</p>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-amber-50 border border-amber-300 text-amber-800 text-xs font-medium">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-6">
    <h2 class="text-sm font-bold text-slate-900 mb-4">Form Transaksi Baru</h2>

    <form method="POST" action="{{ route('outgoing.store') }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Transaksi</label>
                <input type="text" value="{{ $nextTrxNumber }}" readonly class="w-full rounded-lg border-slate-300 bg-slate-50 text-xs font-semibold text-slate-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tujuan</label>
                <select name="destination" required class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Pilih tujuan</option>
                    <option value="Bagian Produksi">Bagian Produksi</option>
                    <option value="Bagian Umum">Bagian Umum</option>
                    <option value="Bagian IT">Bagian IT</option>
                    <option value="Bagian Keuangan">Bagian Keuangan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Dokumen / Ref</label>
                <input type="text" name="reference_doc" placeholder="REQ-2026-001" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
        </div>

        <div class="overflow-x-auto border border-slate-200 rounded-lg mb-4">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500">
                        <th class="py-2.5 px-3 font-semibold w-10">No</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                        <th class="py-2.5 px-3 font-semibold w-28">Jml Keluar</th>
                        <th class="py-2.5 px-3 font-semibold">Lokasi Asal</th>
                        <th class="py-2.5 px-3 font-semibold w-16 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="outgoingRows" class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-2 px-3 row-num">1</td>
                        <td class="py-2 px-3">
                            <select name="items[0][item_id]" required class="w-full rounded-lg border-slate-300 text-xs">
                                <option value="">Pilih barang...</option>
                                @foreach($items as $it)
                                    <option value="{{ $it->id }}">{{ $it->code }} - {{ $it->name }} (Stok: {{ $it->total_stock ?? 0 }} {{ $it->unit->abbreviation ?? '' }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 px-3">
                            <input type="number" name="items[0][quantity]" min="1" value="1" required class="w-full rounded-lg border-slate-300 text-xs">
                        </td>
                        <td class="py-2 px-3">
                            <select name="items[0][location_id]" required class="w-full rounded-lg border-slate-300 text-xs">
                                <option value="">Pilih lokasi...</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->parent->parent->name ?? '' }} / {{ $loc->code }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 px-3 text-center">
                            <button type="button" onclick="removeOutRow(this)" class="text-red-500 hover:underline font-medium">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" onclick="addOutgoingRow()" class="mb-4 text-xs font-semibold text-blue-600 hover:underline">
            + Pilih barang / tambah baris...
        </button>

        <div class="flex flex-wrap items-end justify-between gap-4 pt-2 border-t border-slate-100">
            <div class="w-full md:w-1/2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label>
                <input type="text" name="notes" placeholder="Keperluan pemakaian barang..." class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div class="flex items-center gap-2">
                <button type="reset" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Batal</button>
                <button type="submit" name="action_type" value="draf" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-lg text-xs font-semibold">Simpan Draf</button>
                <button type="submit" name="action_type" value="selesai" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Simpan</button>
            </div>
        </div>
    </form>
</div>

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
    <h2 class="text-sm font-bold text-slate-900 mb-3">Riwayat Transaksi</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">No. Transaksi</th>
                    <th class="py-2.5 px-3 font-semibold">Tanggal</th>
                    <th class="py-2.5 px-3 font-semibold">Tujuan</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Jml Item</th>
                    <th class="py-2.5 px-3 font-semibold">Petugas</th>
                    <th class="py-2.5 px-3 font-semibold">Status</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($transactions as $trx)
                    <tr>
                        <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $trx->transaction_number }}</td>
                        <td class="py-2.5 px-3">{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y') }}</td>
                        <td class="py-2.5 px-3">{{ $trx->destination }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $trx->items_count }}</td>
                        <td class="py-2.5 px-3">{{ $trx->user->name ?? '-' }}</td>
                        <td class="py-2.5 px-3 font-semibold {{ $trx->status === 'selesai' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ ucfirst($trx->status) }}
                        </td>
                        <td class="py-2.5 px-3 space-x-2">
                            <a href="{{ route('outgoing.print', $trx) }}" target="_blank" class="text-blue-600 hover:underline">[Cetak]</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    let outIdx = 1;
    function addOutgoingRow() {
        const tbody = document.getElementById('outgoingRows');
        const firstRow = tbody.rows[0].cloneNode(true);
        firstRow.querySelectorAll('select, input').forEach(el => {
            el.name = el.name.replace(/\[\d+\]/, `[${outIdx}]`);
            if (el.tagName === 'INPUT') el.value = 1;
            else el.selectedIndex = 0;
        });
        tbody.appendChild(firstRow);
        outIdx++;
        renumberOutRows();
    }
    function removeOutRow(btn) {
        const tbody = document.getElementById('outgoingRows');
        if (tbody.rows.length > 1) {
            btn.closest('tr').remove();
            renumberOutRows();
        }
    }
    function renumberOutRows() {
        document.querySelectorAll('#outgoingRows .row-num').forEach((td, i) => td.innerText = i + 1);
    }
</script>
@endsection