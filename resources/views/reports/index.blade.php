@extends('layouts.app')
@section('title', 'Laporan - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Laporan</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Laporan</p>
</div>

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-5 print:hidden">
    <h2 class="text-sm font-bold text-slate-900 mb-4">Filter Laporan</h2>

    <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Laporan</label>
                <select name="type" class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="stok" {{ $type === 'stok' ? 'selected' : '' }}>Laporan Stok</option>
                    <option value="masuk" {{ $type === 'masuk' ? 'selected' : '' }}>Laporan Barang Masuk</option>
                    <option value="keluar" {{ $type === 'keluar' ? 'selected' : '' }}>Laporan Barang Keluar</option>
                    <option value="mutasi" {{ $type === 'mutasi' ? 'selected' : '' }}>Laporan Mutasi</option>
                    <option value="minimum" {{ $type === 'minimum' ? 'selected' : '' }}>Laporan Stok Minimum</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Dari</label>
                <input type="date" name="from" value="{{ $from }}" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai</label>
                <input type="date" name="to" value="{{ $to }}" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Semua</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Tampilkan</button>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-500">Tampilkan per jenis:</span>
                @foreach(['stok' => 'Stok', 'masuk' => 'Barang Masuk', 'keluar' => 'Barang Keluar', 'mutasi' => 'Mutasi', 'minimum' => 'Stok Minimum'] as $k => $lbl)
                    <a href="{{ route('reports.index', ['type' => $k, 'from' => $from, 'to' => $to]) }}"
                       class="px-3 py-1.5 rounded-lg border {{ $type === $k ? 'bg-blue-50 border-blue-300 text-blue-700 font-semibold' : 'border-slate-200 text-slate-700' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>

            <div class="flex gap-2">
                <button type="button" onclick="window.print()" class="px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50">Export PDF</button>
                <a href="{{ route('reports.excel', ['from' => $from, 'to' => $to]) }}" class="px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold hover:bg-slate-50">Export Excel</a>
            </div>
        </div>
    </form>
</div>

<!-- Pratinjau Laporan -->
<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs">
    <div class="text-center mb-5">
        <h2 class="text-sm font-bold text-slate-900 uppercase">LAPORAN STOK BARANG</h2>
        <p class="text-xs text-slate-500">Periode {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">No</th>
                    <th class="py-2.5 px-3 font-semibold">Kode</th>
                    <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Stok Awal</th>
                    <th class="py-2.5 px-3 font-semibold text-right text-emerald-600">Masuk</th>
                    <th class="py-2.5 px-3 font-semibold text-right text-amber-600">Keluar</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Stok Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($rows as $i => $r)
                    <tr>
                        <td class="py-2.5 px-3">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-semibold">{{ $r->code }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900">{{ $r->name }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $r->awal }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold text-emerald-600">{{ $r->masuk }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold text-amber-600">{{ $r->keluar }}</td>
                        <td class="py-2.5 px-3 text-right font-bold text-slate-900">{{ $r->akhir }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection