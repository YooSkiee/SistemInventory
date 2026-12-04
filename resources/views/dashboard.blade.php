@extends('layouts.app')
@section('title', 'Dashboard - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Dashboard</p>
</div>

<!-- 4 Kartu KPI -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <p class="text-xs font-medium text-slate-500">Total Barang</p>
        <p class="text-2xl font-bold text-blue-600 mt-2">{{ number_format($totalItems, 0, ',', '.') }}</p>
        <p class="text-[11px] text-slate-400 mt-1">jenis barang</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <p class="text-xs font-medium text-slate-500">Barang Masuk</p>
        <p class="text-2xl font-bold text-emerald-600 mt-2">{{ number_format($incomingThisMonth, 0, ',', '.') }}</p>
        <p class="text-[11px] text-slate-400 mt-1">bulan ini</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <p class="text-xs font-medium text-slate-500">Barang Keluar</p>
        <p class="text-2xl font-bold text-amber-600 mt-2">{{ number_format($outgoingThisMonth, 0, ',', '.') }}</p>
        <p class="text-[11px] text-slate-400 mt-1">bulan ini</p>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <p class="text-xs font-medium text-slate-500">Stok Minimum</p>
        <p class="text-2xl font-bold text-red-600 mt-2">{{ number_format($minStockCount, 0, ',', '.') }}</p>
        <p class="text-[11px] text-slate-400 mt-1">perlu restock</p>
    </div>
</div>

<!-- Grafik & Tabel Stok Minimum -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <!-- Grafik Barang Masuk vs Keluar -->
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Grafik Barang Masuk vs Keluar (per bulan)</h2>
        <div class="h-60">
            <canvas id="inventoryChart"></canvas>
        </div>
        <div class="flex items-center gap-4 mt-3 text-[11px] text-slate-500">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-600 inline-block"></span> Hijau = Masuk</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-amber-600 inline-block"></span> Oranye = Keluar</span>
        </div>
    </div>

    <!-- Barang Stok Minimum -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-slate-900">Barang Stok Minimum</h2>
            <a href="{{ route('stocks.index', ['tab' => 'minimum']) }}" class="text-[11px] text-blue-600 hover:underline font-medium">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                        <th class="py-2 px-2.5 font-semibold">Barang</th>
                        <th class="py-2 px-2.5 font-semibold text-right">Stok</th>
                        <th class="py-2 px-2.5 font-semibold text-right">Min</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($minStockItems->take(5) as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-2.5 font-medium text-slate-800">{{ $item->name }}</td>
                            <td class="py-2.5 px-2.5 text-right font-bold text-red-600">{{ $item->total_stock ?? 0 }}</td>
                            <td class="py-2.5 px-2.5 text-right text-slate-500">{{ $item->min_stock }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-6 text-center text-slate-400">Semua stok aman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Transaksi Terakhir -->
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
    <h2 class="text-sm font-bold text-slate-900 mb-3">Transaksi Terakhir</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">Tanggal</th>
                    <th class="py-2.5 px-3 font-semibold">Jenis</th>
                    <th class="py-2.5 px-3 font-semibold">Barang</th>
                    <th class="py-2.5 px-3 font-semibold text-right">Jumlah</th>
                    <th class="py-2.5 px-3 font-semibold">Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentMovements as $move)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 text-slate-600">{{ $move->created_at->format('d/m/Y') }}</td>
                        <td class="py-2.5 px-3 font-semibold {{ $move->type === 'masuk' ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ ucfirst($move->type) }}
                        </td>
                        <td class="py-2.5 px-3 text-slate-800 font-medium">
                            {{ $move->item->name ?? '-' }} ({{ $move->item->unit->abbreviation ?? '' }})
                        </td>
                        <td class="py-2.5 px-3 text-right font-semibold text-slate-800">
                            {{ $move->type === 'masuk' ? $move->qty_in : $move->qty_out }}
                        </td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $move->user->name ?? 'Admin' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-400">Belum ada riwayat transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('inventoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Masuk',
                    data: @json($chartIn),
                    backgroundColor: '#16a34a',
                    borderRadius: 4,
                    barPercentage: 0.65
                },
                {
                    label: 'Keluar',
                    data: @json($chartOut),
                    backgroundColor: '#d97706',
                    borderRadius: 4,
                    barPercentage: 0.65
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection