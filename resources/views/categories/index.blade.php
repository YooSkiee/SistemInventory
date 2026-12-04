@extends('layouts.app')
@section('title', 'Kategori Barang - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Kategori Barang</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Master Data > Kategori</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." class="rounded-lg border-slate-300 text-xs w-60">
            <button type="submit" class="px-3 py-2 bg-slate-100 rounded-lg text-xs font-semibold">Cari</button>
        </form>

        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">No</th>
                    <th class="py-2.5 px-3 font-semibold">Nama Kategori</th>
                    <th class="py-2.5 px-3 font-semibold">Kode</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Jml Barang</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $i => $cat)
                    <tr>
                        <td class="py-2.5 px-3">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900">{{ $cat->name }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $cat->code }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $cat->items_count }}</td>
                        <td class="py-2.5 px-3 space-x-2">
                            <button type="button" onclick='editCat(@json($cat))' class="text-blue-600 hover:underline">[Ubah]</button>
                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">[Hapus]</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 id="catTitle" class="text-sm font-bold text-slate-900 mb-4">Form Kategori</h2>
        <form id="catForm" method="POST" action="{{ route('categories.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="catMethod" value="POST">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" id="c_name" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kode</label>
                <input type="text" name="code" id="c_code" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Induk Kategori</label>
                <select name="parent_id" id="c_parent" class="w-full rounded-lg border-slate-300 text-xs">
                    <option value="">Tanpa induk</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold">Simpan</button>
                <button type="button" onclick="resetCat()" class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Pengelompokan Barang (Pohon) -->
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs text-xs">
    <h2 class="text-sm font-bold text-slate-900 mb-3">Pengelompokan Barang (pohon)</h2>
    <ul class="space-y-2 text-slate-700">
        @foreach($tree as $root)
            <li class="font-semibold">- {{ $root->name }}
                @if($root->children->count())
                    <ul class="pl-5 mt-1 space-y-1 font-normal text-slate-600">
                        @foreach($root->children as $child)
                            <li>. {{ $child->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>

<script>
    function editCat(c) {
        document.getElementById('catTitle').innerText = 'Ubah Kategori: ' + c.name;
        document.getElementById('catForm').action = '/categories/' + c.id;
        document.getElementById('catMethod').value = 'PUT';
        document.getElementById('c_name').value = c.name;
        document.getElementById('c_code').value = c.code;
        document.getElementById('c_parent').value = c.parent_id || '';
    }
    function resetCat() {
        document.getElementById('catTitle').innerText = 'Form Kategori';
        document.getElementById('catForm').action = "{{ route('categories.store') }}";
        document.getElementById('catMethod').value = 'POST';
        document.getElementById('catForm').reset();
    }
</script>
@endsection