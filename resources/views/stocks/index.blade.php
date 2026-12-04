@extends('layouts.app')
@section('title', 'Manajemen Stok - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Manajemen Stok</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Stok</p>
</div>

<!-- Tab Navigasi -->
<div class="flex flex-wrap items-center gap-2 mb-4">
    <a href="{{ route('stocks.index', ['tab' => 'tersedia']) }}"
       class="px-3.5 py-2 rounded-lg text-xs font-semibold {{ $tab === 'tersedia' ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
        Stok Tersedia
    </a>
    <a href="{{ route('stocks.index', ['tab' => 'minimum']) }}"
       class="px-3.5 py-2 rounded-lg text-xs font-semibold {{ $tab === 'minimum' ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
        Stok Minimum
    </a>
</div>

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-5">
    <form method="GET" action="{{ route('stocks.index') }}" class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..." class="rounded-lg border-slate-300 text-xs w-56">
            <select name="category_id" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-2 bg-slate-100 rounded-lg text-xs font-semibold">Filter</button>
        </div>

        <a href="{{ route('stocks.export') }}" class="px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-50">
            Export CSV
        </a>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">Kode</th>
                    <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                    <th class="py-2.5 px-3 font-semibold">Kategori</th>
                    <th class="py-2.5 px-3 font-semibold">Gudang Default</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Stok</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Min</th>
                    <th class="py-2.5 px-3 font-semibold">Status</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($items as $item)
                    @php $stok = $item->total_stock ?? 0; $isMin = $stok <= $item->min_stock; @endphp
                    <tr>
                        <td class="py-2.5 px-3 font-semibold">{{ $item->code }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900">{{ $item->name }}</td>
                        <td class="py-2.5 px-3">{{ $item->category->code ?? '-' }}</td>
                        <td class="py-2.5 px-3">{{ $item->defaultLocation->parent->parent->name ?? 'Gudang Utama' }}</td>
                        <td class="py-2.5 px-3 text-right font-bold">{{ $stok }}</td>
                        <td class="py-2.5 px-3 text-right text-slate-500">{{ $item->min_stock }}</td>
                        <td class="py-2.5 px-3 font-bold {{ $isMin ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ $isMin ? 'MINIMUM' : 'Aman' }}
                        </td>
                        <td class="py-2.5 px-3">
                            <a href="{{ route('stocks.index', ['tab' => $tab, 'item_id' => $item->id]) }}" class="text-blue-600 hover:underline font-medium">
                                [Kartu Stok]
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Kartu Stok Barang Terpilih -->
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-5">
    <h2 class="text-sm font-bold text-slate-900 mb-3">
        Kartu Stok: {{ $selectedItem ? "{$selectedItem->code} {$selectedItem->name}" : '-' }}
    </h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">Tanggal</th>
                    <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                    <th class="py-2.5 px-3 font-semibold text-right text-emerald-600">Masuk</th>
                    <th class="py-2.5 px-3 font-semibold text-right text-amber-600">Keluar</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Saldo</th>
                    <th class="py-2.5 px-3 font-semibold">Ref</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $m)
                    <tr>
                        <td class="py-2.5 px-3">{{ $m->created_at->format('d/m/Y') }}</td>
                        <td class="py-2.5 px-3">{{ $m->description }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold text-emerald-600">{{ $m->qty_in > 0 ? $m->qty_in : '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold text-amber-600">{{ $m->qty_out > 0 ? $m->qty_out : '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-bold text-slate-900">{{ $m->balance }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $m->reference_number ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-4 text-center text-slate-400">Belum ada riwayat mutasi stok untuk barang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="flex gap-3">
    <a href="{{ route('opnames.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Mulai Stock Opname</a>
    <a href="{{ route('notifications.index') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Lihat Notifikasi Stok Minimum</a>
</div>
@endsection