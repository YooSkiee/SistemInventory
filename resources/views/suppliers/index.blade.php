<!-- resources/views/suppliers/index.blade.php -->
@extends('layouts.app')
@section('title', 'Data Supplier - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Data Supplier</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Master Data > Supplier</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
            <form method="GET" class="mb-4 flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari supplier..." class="rounded-lg border-slate-300 text-xs w-60">
                <button type="submit" class="px-3 py-2 bg-slate-100 rounded-lg text-xs font-semibold">Cari</button>
            </form>

            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-3 font-semibold">Kode</th>
                        <th class="py-2.5 px-3 font-semibold">Nama Supplier</th>
                        <th class="py-2.5 px-3 font-semibold">Kontak</th>
                        <th class="py-2.5 px-3 font-semibold">Telepon</th>
                        <th class="py-2.5 px-3 font-semibold">Kota</th>
                        <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($suppliers as $sup)
                        <tr>
                            <td class="py-2.5 px-3 font-semibold">{{ $sup->code }}</td>
                            <td class="py-2.5 px-3 font-medium text-slate-900">{{ $sup->name }}</td>
                            <td class="py-2.5 px-3">{{ $sup->contact_person ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $sup->phone ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $sup->city ?? '-' }}</td>
                            <td class="py-2.5 px-3 space-x-1.5">
                                <button type="button" onclick='showSupplierDetail(@json($sup))' class="text-slate-600 hover:underline">[Detail]</button>
                                <button type="button" onclick='editSupplier(@json($sup))' class="text-blue-600 hover:underline">[Ubah]</button>
                                <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" class="inline" onsubmit="return confirm('Hapus supplier?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">[Hapus]</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Detail Supplier Terpilih -->
        <div id="supplierDetailBox" class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs text-xs">
            <h3 class="font-bold text-slate-900 mb-2">Detail Supplier (terpilih)</h3>
            <p id="sd_line1" class="text-slate-700 font-medium">{{ $suppliers->first()?->name ?? '-' }} | {{ $suppliers->first()?->contact_person ?? '-' }} | {{ $suppliers->first()?->phone ?? '-' }} | {{ $suppliers->first()?->email ?? '-' }}</p>
            <p id="sd_line2" class="text-slate-500 mt-1">Alamat: {{ $suppliers->first()?->address ?? '-' }} | Riwayat pasokan: {{ $suppliers->first()?->incoming_transactions_count ?? 0 }} transaksi</p>
        </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 id="supTitle" class="text-sm font-bold text-slate-900 mb-4">Form Supplier & Kontak</h2>
        <form id="supForm" method="POST" action="{{ route('suppliers.store') }}" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="supMethod" value="POST">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Supplier</label>
                <input type="text" name="name" id="s_name" required class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kontak</label>
                <input type="text" name="contact_person" id="s_contact" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" id="s_phone" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="s_email" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kota</label>
                <input type="text" name="city" id="s_city" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" id="s_address" rows="2" class="w-full rounded-lg border-slate-300 text-xs"></textarea>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold">Simpan</button>
                <button type="button" onclick="resetSup()" class="px-4 py-2 border border-slate-300 rounded-lg text-xs font-semibold">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showSupplierDetail(s) {
        document.getElementById('sd_line1').innerText = `${s.name} | ${s.contact_person || '-'} | ${s.phone || '-'} | ${s.email || '-'}`;
        document.getElementById('sd_line2').innerText = `Alamat: ${s.address || '-'} | Riwayat pasokan: ${s.incoming_transactions_count || 0} transaksi`;
    }
    function editSupplier(s) {
        document.getElementById('supTitle').innerText = 'Ubah Supplier: ' + s.code;
        document.getElementById('supForm').action = '/suppliers/' + s.id;
        document.getElementById('supMethod').value = 'PUT';
        document.getElementById('s_name').value = s.name;
        document.getElementById('s_contact').value = s.contact_person || '';
        document.getElementById('s_phone').value = s.phone || '';
        document.getElementById('s_email').value = s.email || '';
        document.getElementById('s_city').value = s.city || '';
        document.getElementById('s_address').value = s.address || '';
    }
    function resetSup() {
        document.getElementById('supTitle').innerText = 'Form Supplier & Kontak';
        document.getElementById('supForm').action = "{{ route('suppliers.store') }}";
        document.getElementById('supMethod').value = 'POST';
        document.getElementById('supForm').reset();
    }
</script>
@endsection