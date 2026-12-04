<!-- resources/views/settings/index.blade.php -->
@extends('layouts.app')
@section('title', 'Pengaturan Sistem - Sistem Inventory')

@section('content')
<div class="mb-5">
    <h1 class="text-xl font-bold text-slate-900">Pengaturan Sistem</h1>
    <p class="text-xs text-slate-500 mt-0.5">Beranda > Pengaturan</p>
</div>

<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-xs max-w-4xl">
    <h2 class="text-sm font-bold text-slate-900 mb-4">Profil Organisasi & Konfigurasi</h2>

    <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Organisasi</label>
            <input type="text" name="org_name" value="{{ $settings['org_name'] ?? 'PT Contoh Sejahtera' }}" required class="w-full rounded-lg border-slate-300 text-xs">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
            <input type="text" name="org_address" value="{{ $settings['org_address'] ?? '' }}" class="w-full rounded-lg border-slate-300 text-xs">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="org_phone" value="{{ $settings['org_phone'] ?? '' }}" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="org_email" value="{{ $settings['org_email'] ?? '' }}" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Timeout Sesi (Menit)</label>
                <input type="number" name="session_timeout" value="{{ $settings['session_timeout'] ?? 30 }}" min="5" class="w-full rounded-lg border-slate-300 text-xs">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold">Simpan</button>
        </div>
    </form>
</div>
@endsection