<?php

namespace App\Http\Controllers;

use App\Models\{Setting, AuditLog};
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'org_name' => ['required', 'string', 'max:255'],
            'org_address' => ['nullable', 'string'],
            'org_phone' => ['nullable', 'string', 'max:50'],
            'org_email' => ['nullable', 'email'],
            'session_timeout' => ['nullable', 'integer', 'min:5'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        AuditLog::record('Ubah', 'Pengaturan Sistem', 'Memperbarui profil & konfigurasi sistem');

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}