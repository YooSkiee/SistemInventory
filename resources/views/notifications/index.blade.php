@extends('layouts.app')
@section('title', 'Notifikasi - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Notifikasi</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Notifikasi</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(['all' => 'Semua', 'stok_minimum' => 'Stok Minimum', 'transaksi' => 'Transaksi', 'unread' => 'Belum Dibaca'] as $k => $lbl)
                <a href="{{ route('notifications.index', ['filter' => $k]) }}"
                   class="px-3.5 py-2 rounded-lg text-xs font-semibold {{ $filter === $k ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                    {{ $lbl }}
                </a>
            @endforeach
        </div>

        <div class="space-y-3">
            @forelse($notifications as $n)
                <div class="p-3.5 rounded-xl border {{ $n->is_read ? 'border-slate-200 bg-white' : 'border-blue-200 bg-blue-50/40' }} flex items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $n->type === 'stok_minimum' ? 'bg-red-600 text-white' : 'bg-blue-100 text-blue-600' }}">
                            {{ $n->type === 'stok_minimum' ? '!' : 'i' }}
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-900">{{ $n->title }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $n->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    @if(!$n->is_read)
                        <form method="POST" action="{{ route('notifications.read', $n) }}">
                            @csrf
                            <button type="submit" class="text-xs text-blue-600 hover:underline font-medium shrink-0">[Tandai dibaca]</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-center text-xs text-slate-400 py-8">Tidak ada notifikasi.</p>
            @endforelse
        </div>

        <div class="flex flex-wrap items-center gap-3 mt-5 pt-4 border-t border-slate-100">
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                <button type="submit" class="px-3.5 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-700">Tandai Semua Dibaca</button>
            </form>
            <a href="{{ route('incoming.index') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">
                Rencanakan Restock (Barang Masuk)
            </a>
        </div>
    </div>

    <!-- Panel Pengaturan Notifikasi -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Pengaturan Notifikasi</h2>
        <div class="space-y-4 text-xs text-slate-700">
            <label class="flex items-center justify-between">
                <span>Peringatan stok minimum</span>
                <input type="checkbox" checked class="rounded text-blue-600">
            </label>
            <label class="flex items-center justify-between">
                <span>Notifikasi barang masuk</span>
                <input type="checkbox" checked class="rounded text-blue-600">
            </label>
            <label class="flex items-center justify-between">
                <span>Notifikasi barang keluar</span>
                <input type="checkbox" checked class="rounded text-blue-600">
            </label>
            <label class="flex items-center justify-between">
                <span>Notifikasi stock opname</span>
                <input type="checkbox" checked class="rounded text-blue-600">
            </label>
            <label class="flex items-center justify-between">
                <span>Kirim ke email</span>
                <input type="checkbox" class="rounded text-blue-600">
            </label>
        </div>
    </div>
</div>
@endsection