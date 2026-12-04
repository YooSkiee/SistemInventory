<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <div class="flex flex-col items-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-blue-600 text-white font-bold text-xl flex items-center justify-center mb-4">
                I
            </div>
            <h1 class="text-xl font-bold text-slate-900">Masuk ke Sistem Inventory</h1>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Username / Email</label>
                <input type="text" name="login" value="{{ old('login') }}" placeholder="nama@perusahaan.com atau budi" required autofocus
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="flex items-center justify-between text-sm pt-1">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                    <span>Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline font-medium">Lupa kata sandi?</a>
                @endif
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition mt-2">
                MASUK
            </button>

            @error('login')
                <p class="text-center text-xs text-red-600 font-medium pt-2">{{ $message }}</p>
            @enderror
        </form>
    </div>
</body>
</html>