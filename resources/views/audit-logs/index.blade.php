<!-- resources/views/audit-logs/index.blade.php -->
@extends('layouts.app')
@section('title', 'Audit Log - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Audit Log</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Audit Log</p>
</div>

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs mb-5">
    <form method="GET" action="{{ route('audit-logs.index') }}" class="flex flex-wrap items-center gap-2.5 mb-4">
        <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-slate-300 text-xs">
        <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-slate-300 text-xs">
        <select name="user_id" class="rounded-lg border-slate-300 text-xs">
            <option value="">Semua Pengguna</option>
            @foreach($users as $u)
                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->username }}</option>
            @endforeach
        </select>
        <select name="module" class="rounded-lg border-slate-300 text-xs">
            <option value="">Semua Modul</option>
            @foreach($modules as $m)
                <option value="{{ $m }}" {{ request('module') == $m ? 'selected' : '' }}>{{ $m }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2.5 px-3 font-semibold">Waktu</th>
                    <th class="py-2.5 px-3 font-semibold">Pengguna</th>
                    <th class="py-2.5 px-3 font-semibold">Aksi</th>
                    <th class="py-2.5 px-3 font-semibold">Modul</th>
                    <th class="py-2.5 px-3 font-semibold">Keterangan</th>
                    <th class="py-2.5 px-3 font-semibold">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($logs as $log)
                    <tr class="hover:bg-slate-50 {{ $selectedLog && $selectedLog->id === $log->id ? 'bg-blue-50/40' : '' }}">
                        <td class="py-2.5 px-3">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-2.5 px-3 font-medium">{{ $log->user->username ?? 'system' }}</td>
                        <td class="py-2.5 px-3 font-semibold">{{ $log->action }}</td>
                        <td class="py-2.5 px-3">{{ $log->module }}</td>
                        <td class="py-2.5 px-3 text-slate-700">{{ $log->description }}</td>
                        <td class="py-2.5 px-3">
                            <a href="{{ route('audit-logs.index', array_merge(request()->query(), ['log_id' => $log->id])) }}" class="text-blue-600 hover:underline">[Pilih]</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>

<!-- Detail Perubahan Data (log terpilih) -->
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
    <h2 class="text-sm font-bold text-slate-900 mb-3">Detail Perubahan Data (log terpilih)</h2>
    @if($selectedLog && ($selectedLog->old_values || $selectedLog->new_values))
        @php
            $keys = array_unique(array_merge(array_keys($selectedLog->old_values ?? []), array_keys($selectedLog->new_values ?? [])));
        @endphp
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 bg-slate-50">
                    <th class="py-2 px-3 font-semibold">Field</th>
                    <th class="py-2 px-3 font-semibold">Nilai Lama</th>
                    <th class="py-2 px-3 font-semibold">Nilai Baru</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($keys as $k)
                    <tr>
                        <td class="py-2 px-3 font-mono text-slate-700">{{ $k }}</td>
                        <td class="py-2 px-3 text-slate-500">{{ is_array($selectedLog->old_values[$k] ?? null) ? json_encode($selectedLog->old_values[$k]) : ($selectedLog->old_values[$k] ?? '-') }}</td>
                        <td class="py-2 px-3 font-semibold text-slate-900">{{ is_array($selectedLog->new_values[$k] ?? null) ? json_encode($selectedLog->new_values[$k]) : ($selectedLog->new_values[$k] ?? '-') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-xs text-slate-400">Tidak ada rincian perubahan field pada log ini.</p>
    @endif
</div>
@endsection