<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Login Admin — Marhaba Karpet</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}" />
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gradient-to-br from-[#06135E] via-[#0A24B8] to-[#0000FE] flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-white/20 space-y-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" class="h-12 w-12 rounded-2xl border border-[#0000FE]/20" />
            <div>
                <h1 class="text-xl font-extrabold text-[#06135E]">Admin Marhaba Karpet</h1>
                <p class="text-xs text-slate-500">Kelola Pesanan, Harga Reseller & Nota Manual</p>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@karpetmarhaba.com') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0A24B8] focus:outline-none" />
            </div>
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" id="password" name="password" value="" placeholder="Masukkan kata sandi" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#0A24B8] focus:outline-none" />
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="h-4 w-4 accent-[#0A24B8]" />
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit" class="w-full rounded-full bg-[#0A24B8] py-3 text-sm font-extrabold text-white hover:bg-[#081C91] transition cursor-pointer">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="rounded-2xl border border-[#DBE4FF] bg-[#EEF2FF] p-3 text-[11px] text-[#06135E]">
            <strong>Akun Demo Pemilik:</strong><br />
            Email: <code>admin@karpetmarhaba.com</code> • Sandi: <code>marhaba2026</code>
        </div>

        <div class="text-center">
            <a href="{{ route('storefront.index') }}" class="text-xs font-bold text-[#0A24B8] hover:underline">← Kembali ke Halaman Toko</a>
        </div>
    </div>
</body>

</html>
