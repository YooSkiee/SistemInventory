<!-- resources/views/incoming/print.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak {{ $incoming->transaction_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 text-xs text-slate-800" onload="window.print()">
    <div class="max-w-2xl mx-auto border border-slate-300 p-6">
        <div class="flex justify-between border-b pb-4 mb-4">
            <div>
                <h1 class="text-base font-bold">BUKTI BARANG MASUK</h1>
                <p class="text-slate-500">No: {{ $incoming->transaction_number }}</p>
            </div>
            <div class="text-right">
                <p>Tanggal: {{ \Carbon\Carbon::parse($incoming->transaction_date)->format('d/m/Y') }}</p>
                <p>Supplier: {{ $incoming->supplier->name }}</p>
            </div>
        </div>
        <table class="w-full border-collapse border border-slate-300 mb-6">
            <thead>
                <tr class="bg-slate-100">
                    <th class="border border-slate-300 p-2 text-left">Kode</th>
                    <th class="border border-slate-300 p-2 text-left">Nama Barang</th>
                    <th class="border border-slate-300 p-2 text-left">Lokasi</th>
                    <th class="border border-slate-300 p-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incoming->items as $it)
                    <tr>
                        <td class="border border-slate-300 p-2">{{ $it->item->code }}</td>
                        <td class="border border-slate-300 p-2">{{ $it->item->name }}</td>
                        <td class="border border-slate-300 p-2">{{ $it->location->code }}</td>
                        <td class="border border-slate-300 p-2 text-right">{{ $it->quantity }} {{ $it->item->unit->abbreviation ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p>Petugas: <strong>{{ $incoming->user->name }}</strong></p>
    </div>
</body>
</html>