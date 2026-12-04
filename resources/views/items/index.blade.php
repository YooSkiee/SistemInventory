@extends('layouts.app')
@section('title', 'Master Data Barang - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Master Data Barang</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Master Data > Barang</p>
</div>

<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" action="{{ route('items.index') }}" class="flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama barang..."
            class="rounded-lg border-slate-300 text-xs w-64">
        <button type="submit" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">Cari</button>
    </form>
    <button type="button" onclick="resetItemForm()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">
        + Tambah Barang
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <!-- Tabel Barang -->
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Barang</th>
                        <th class="py-2.5 px-3 font-semibold">Kategori</th>
                        <th class="py-2.5 px-3 font-semibold">Satuan</th>
                        <th class="py-2.5 px-3 font-semibold text-right">Stok</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($items as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 font-semibold text-slate-700">{{ $item->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $item->name }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $item->category->code ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-slate-600">{{ $item->unit->abbreviation ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-right font-bold {{ ($item->total_stock ?? 0) <= $item->min_stock ? 'text-red-600' : 'text-slate-800' }}">
                                {{ $item->total_stock ?? 0 }}
                            </td>
                            <td class="py-2.5 px-3 space-x-2">
                                <button type="button" onclick='editItem(@json($item))' class="text-blue-600 hover:underline font-medium">[Ubah]</button>
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">[Hapus]</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $items->links() }}</div>
    </div>

    <!-- Form Tambah / Ubah Barang -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 id="itemFormTitle" class="text-sm font-bold text-slate-900 mb-4">Form Tambah / Ubah Barang</h2>
        <form id="itemForm" method="POST" action="{{ route('items.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="itemFormMethod" value="POST">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Barang</label>
                <input type="text" name="code" id="i_code" value="{{ $nextCode }}" required class="w-full rounded-lg border-slate-300 text-xs bg-slate-50">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                <input type="text" name="name" id="i_name" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                <select name="category_id" id="i_category_id" required class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                <select name="unit_id" id="i_unit_id" required class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Pilih satuan</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->abbreviation }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Minimum</label>
                <input type="number" name="min_stock" id="i_min_stock" value="10" min="0" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Default</label>
                <select name="default_location_id" id="i_location_id" class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Pilih lokasi</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->parent->parent->name ?? '' }} / {{ $loc->code }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Simpan</button>
                <button type="button" onclick="resetItemForm()" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-xs font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editItem(item) {
        document.getElementById('itemFormTitle').innerText = 'Ubah Barang: ' + item.code;
        document.getElementById('itemForm').action = '/items/' + item.id;
        document.getElementById('itemFormMethod').value = 'PUT';
        document.getElementById('i_code').value = item.code;
        document.getElementById('i_name').value = item.name;
        document.getElementById('i_category_id').value = item.category_id;
        document.getElementById('i_unit_id').value = item.unit_id;
        document.getElementById('i_min_stock').value = item.min_stock;
        document.getElementById('i_location_id').value = item.default_location_id || '';
    }

    function resetItemForm() {
        document.getElementById('itemFormTitle').innerText = 'Form Tambah / Ubah Barang';
        document.getElementById('itemForm').action = "{{ route('items.store') }}";
        document.getElementById('itemFormMethod').value = 'POST';
        document.getElementById('itemForm').reset();
        document.getElementById('i_code').value = "{{ $nextCode }}";
    }
</script>
@endsection