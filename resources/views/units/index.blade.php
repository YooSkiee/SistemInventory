<!-- resources/views/units/index.blade.php -->
@extends('layouts.app')
@section('title', 'Satuan Barang - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Satuan Barang</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Master Data > Satuan</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari satuan..." class="rounded-lg border-slate-300 text-xs w-60">
            <button type="submit" class="px-3 py-2 bg-slate-100 rounded-lg text-xs font-semibold">Cari</button>
        </form>

        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">No</th>
                    <th class="py-2.5 px-3 font-semibold">Nama Satuan</th>
                    <th class="py-2.5 px-3 font-semibold">Singkatan</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Dipakai</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($units as $i => $u)
                    <tr>
                        <td class="py-2.5 px-3">{{ $i + 1 }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900">{{ $u->name }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $u->abbreviation }}</td>
                        <td class="py-2.5 px-3 text-right">{{ $u->items_count }}</td>
                        <td class="py-2.5 px-3 space-x-2">
                            <button type="button" onclick='editUnit(@json($u))' class="text-blue-600 hover:underline">[Ubah]</button>
                            @if($u->items_count == 0)
                                <form action="{{ route('units.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus satuan?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">[Hapus]</button>
                                </form>
                            @else
                                <span class="text-slate-400 cursor-not-allowed">[Hapus]</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="text-[11px] text-slate-400 mt-4">Catatan: satuan yang sudah dipakai barang tidak dapat dihapus (tombol Hapus nonaktif).</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 id="unitTitle" class="text-sm font-bold text-slate-900 mb-4">Form Satuan</h2>
        <form id="unitForm" method="POST" action="{{ route('units.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="unitMethod" value="POST">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Satuan</label>
                <input type="text" name="name" id="un_name" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Singkatan</label>
                <input type="text" name="abbreviation" id="un_abbr" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold">Simpan</button>
                <button type="button" onclick="resetUnit()" class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editUnit(u) {
        document.getElementById('unitTitle').innerText = 'Ubah Satuan: ' + u.name;
        document.getElementById('unitForm').action = '/units/' + u.id;
        document.getElementById('unitMethod').value = 'PUT';
        document.getElementById('un_name').value = u.name;
        document.getElementById('un_abbr').value = u.abbreviation;
    }
    function resetUnit() {
        document.getElementById('unitTitle').innerText = 'Form Satuan';
        document.getElementById('unitForm').action = "{{ route('units.store') }}";
        document.getElementById('unitMethod').value = 'POST';
        document.getElementById('unitForm').reset();
    }
</script>
@endsection