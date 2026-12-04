<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventory')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    @php
        $unreadNotif = \App\Models\Notification::where('is_read', false)->count();
        $menus = [
            ['route' => 'dashboard', 'label' => '2. Dashboard', 'pattern' => 'dashboard'],
            ['route' => 'users.index', 'label' => '3. Manajemen Pengguna', 'pattern' => 'users.*'],
            ['route' => 'items.index', 'label' => '4. Master Data Barang', 'pattern' => 'items.*'],
            ['route' => 'categories.index', 'label' => '5. Kategori Barang', 'pattern' => 'categories.*'],
            ['route' => 'units.index', 'label' => '6. Satuan Barang', 'pattern' => 'units.*'],
            ['route' => 'suppliers.index', 'label' => '7. Data Supplier', 'pattern' => 'suppliers.*'],
            ['route' => 'locations.index', 'label' => '8. Data Lokasi/Gudang', 'pattern' => 'locations.*'],
            ['route' => 'incoming.index', 'label' => '9. Transaksi Barang Masuk', 'pattern' => 'incoming.*'],
            ['route' => 'outgoing.index', 'label' => '10. Transaksi Barang Keluar', 'pattern' => 'outgoing.*'],
            ['route' => 'stocks.index', 'label' => '11. Manajemen Stok', 'pattern' => 'stocks.*'],
            ['route' => 'opnames.index', 'label' => '12. Stock Opname', 'pattern' => 'opnames.*'],
            ['route' => 'reports.index', 'label' => '13. Laporan', 'pattern' => 'reports.*'],
            ['route' => 'notifications.index', 'label' => '14. Notifikasi', 'pattern' => 'notifications.*'],
            ['route' => 'settings.index', 'label' => '15. Pengaturan Sistem', 'pattern' => 'settings.*'],
            ['route' => 'audit-logs.index', 'label' => '16. Audit Log', 'pattern' => 'audit-logs.*'],
        ];
    @endphp

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#0B1324] text-slate-300 flex flex-col justify-between shrink-0">
            <div>
                <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center">I</div>
                    <span class="text-white font-bold text-base tracking-tight">Sistem Inventory</span>
                </div>

                <nav class="p-3 space-y-1 text-xs font-medium">
                    @foreach($menus as $menu)
                        @php $active = request()->routeIs($menu['pattern']); @endphp
                        <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}"
                           class="block px-3.5 py-2.5 rounded-lg transition {{ $active ? 'bg-blue-600 text-white font-semibold' : 'hover:bg-slate-800/70 hover:text-white' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-xs font-semibold text-rose-400 hover:bg-slate-800 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <form action="{{ Route::has('items.index') ? route('items.index') : '#' }}" method="GET" class="w-80">
                    <input type="text" name="search" placeholder="Cari cepat..."
                        class="w-full rounded-lg border-slate-200 bg-slate-50 text-xs px-3.5 py-2 focus:bg-white focus:border-blue-600 focus:ring-blue-600">
                </form>

                <div class="flex items-center gap-4">
                    <a href="{{ Route::has('notifications.index') ? route('notifications.index') : '#' }}" class="flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900">
                        <span>Notif</span>
                        @if($unreadNotif > 0)
                            <span class="px-2 py-0.5 text-[11px] font-bold bg-red-600 text-white rounded-full">{{ $unreadNotif }}</span>
                        @endif
                    </a>

                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center uppercase">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-700">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <main class="p-6 flex-1">
                @if(session('success'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Modal Peringatan Sesi Akan Berakhir (Menu 1C) -->
    <div id="sessionModal" class="hidden fixed inset-0 bg-slate-900/50 z-50 items-center justify-center p-4">
        <div class="bg-amber-50 border border-amber-300 rounded-xl p-5 max-w-sm w-full shadow-lg">
            <h3 class="font-bold text-slate-900 text-sm">Sesi Akan Berakhir</h3>
            <p class="text-xs text-slate-700 mt-1">Sisa waktu tidak aktif: <span id="sessionCountdown" class="font-bold">02:00</span> menit</p>
            <div class="flex gap-2 mt-4">
                <button type="button" onclick="extendSession()" class="px-3.5 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700">
                    Perpanjang Sesi
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 bg-white border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Simulasi pemantauan idle sesi (Activity Diagram 1)
        let idleSeconds = 0;
        const warnAt = 28 * 60; // menit ke-28 muncul peringatan 2 menit
        const resetIdle = () => { idleSeconds = 0; };
        ['mousemove', 'keydown', 'click'].forEach(evt => document.addEventListener(evt, resetIdle));

        setInterval(() => {
            idleSeconds++;
            if (idleSeconds === warnAt) {
                const modal = document.getElementById('sessionModal');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }, 1000);

        function extendSession() {
            fetch('/ping-session', { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
            idleSeconds = 0;
            const modal = document.getElementById('sessionModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>