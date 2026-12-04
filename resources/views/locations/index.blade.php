<!-- resources/views/locations/index.blade.php -->
@extends('layouts.app')
@section('title', 'Data Lokasi / Gudang - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Data Lokasi / Gudang</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Master Data > Lokasi</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Kiri: Struktur Gudang > Rak > Lokasi -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs text-xs">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Struktur Gudang > Rak > Lokasi</h2>
        <div class="space-y-3">
            @foreach($warehouses as $gudang)
                <div>
                    <div class="flex items-center justify-between font-bold text-slate-900">
                        <a href="{{ route('locations.index', ['selected' => $gudang->id]) }}" class="hover:text-blue-600">[-] {{ $gudang->name }} ({{ $gudang->code }})</a>
                        <form action="{{ route('locations.destroy', $gudang) }}" method="POST" onsubmit="return confirm('Hapus gudang?')">
                            @csrf @method('DELETE')
                            <button class="text-[11px] text-red-500 hover:underline">[Hapus]</button>
                        </form>
                    </div>

                    <div class="pl-5 mt-1.5 space-y-2 border-l border-slate-200 ml-2">
                        @foreach($gudang->children as $rak)
                            <div>
                                <div class="flex items-center justify-between font-semibold text-slate-800">
                                    <a href="{{ route('locations.index', ['selected' => $rak->id]) }}" class="hover:text-blue-600">[-] {{ $rak->name }}</a>
                                    <form action="{{ route('locations.destroy', $rak) }}" method="POST" onsubmit="return confirm('Hapus rak?')">
                                        @csrf @method('DELETE')
                                        <button class="text-[11px] text-red-500 hover:underline">[Hapus]</button>
                                    </form>
                                </div>

                                <div class="pl-5 mt-1 space-y-1 text-slate-600">
                                    @foreach($rak->children as $lok)
                                        <div class="flex items-center justify-between">
                                            <a href="{{ route('locations.index', ['selected' => $lok->id]) }}" class="hover:text-blue-600">
                                                {{ $lok->name }} ({{ $lok->code }})
                                            </a>
                                            <form action="{{ route('locations.destroy', $lok) }}" method="POST" onsubmit="return confirm('Hapus lokasi?')">
                                                @csrf @method('DELETE')
                                                <button class="text-[11px] text-red-500 hover:underline">[Hapus]</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Kanan: Form Gudang/Rak/Lokasi & Isi Lokasi Terpilih -->
    <div class="space-y-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900 mb-4">Form Gudang / Rak / Lokasi</h2>
            <form method="POST" action="{{ route('locations.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe</label>
                    <select name="type" required class="w-full rounded-lg border-slate-300 text-xs">
                        <option value="gudang">Gudang</option>
                        <option value="rak">Rak</option>
                        <option value="lokasi" selected>Lokasi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Induk</label>
                    <select name="parent_id" class="w-full rounded-lg border-slate-300 text-xs">
                        <option value="">-- Tanpa Induk (Khusus Gudang) --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}">{{ ucfirst($p->type) }}: {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode</label>
                    <input type="text" name="code" placeholder="A-03" required class="w-full rounded-lg border-slate-300 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama</label>
                    <input type="text" name="name" placeholder="Lokasi A-03" required class="w-full rounded-lg border-slate-300 text-xs">
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold">Simpan</button>
            </form>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs text-xs">
            <h2 class="text-sm font-bold text-slate-900 mb-3">Isi Lokasi Terpilih ({{ $selectedLocation->name ?? '-' }})</h2>
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                        <th class="py-2 px-3 font-semibold">Barang</th>
                        <th class="py-2 px-3 font-semibold text-right">Stok</th>
                        <th class="py-2 px-3 font-semibold">Sat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locationStocks as $st)
                        <tr>
                            <td class="py-2 px-3 font-medium">{{ $st->item->name }}</td>
                            <td class="py-2 px-3 text-right font-bold">{{ $st->quantity }}</td>
                            <td class="py-2 px-3 text-slate-500">{{ $st->item->unit->abbreviation ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-center text-slate-400">Lokasi masih kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection