<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>@yield('title', 'Panel Admin — Marhaba Karpet')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F6F8FC] text-slate-900">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar (Desktop) & Top Bar (Mobile) -->
        <aside class="bg-[#06135E] text-white lg:w-64 lg:shrink-0 lg:min-h-screen flex flex-col">
            <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" class="h-9 w-9 rounded-xl border border-white/25" />
                    <div>
                        <div class="text-sm font-extrabold leading-tight">Marhaba Karpet</div>
                        <div class="text-[11px] text-blue-200">Panel Admin & Nota</div>
                    </div>
                </a>
                <a href="{{ route('storefront.index') }}" class="lg:hidden rounded-full bg-white/15 px-3 py-1.5 text-[11px] font-bold">Lihat Toko</a>
            </div>

            <!-- Mobile Scrollable Nav / Desktop Vertical Nav -->
            <nav class="flex lg:flex-col gap-1.5 overflow-x-auto no-scrollbar px-3 py-2.5 lg:p-4 text-xs font-bold">
                <a href="{{ route('admin.dashboard') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-[#0000FE] text-white' : 'text-blue-100 hover:bg-white/10' }}">
                    Ringkasan
                </a>
                <a href="{{ route('admin.manual-nota.create') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.manual-nota.*') ? 'bg-[#C99A3B] text-[#06135E]' : 'bg-[#C99A3B]/20 text-[#F6D37A] hover:bg-[#C99A3B]/30' }}">
                    + Buat Nota Manual
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.orders.*') ? 'bg-[#0000FE] text-white' : 'text-blue-100 hover:bg-white/10' }}">
                    Pesanan & Nota
                </a>
                <a href="{{ route('admin.products.index') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.products.*') ? 'bg-[#0000FE] text-white' : 'text-blue-100 hover:bg-white/10' }}">
                    Produk & Harga Reseller
                </a>
                <a href="{{ route('admin.catalogue.index') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.catalogue.*') ? 'bg-[#0000FE] text-white' : 'text-blue-100 hover:bg-white/10' }}">
                    Katalog Majalah
                </a>
                <a href="{{ route('admin.settings.edit') }}"
                   class="shrink-0 rounded-xl px-3.5 py-2.5 {{ request()->routeIs('admin.settings.*') ? 'bg-[#0000FE] text-white' : 'text-blue-100 hover:bg-white/10' }}">
                    Pengaturan Toko
                </a>
            </nav>

            <div class="hidden lg:block mt-auto p-4 border-t border-white/15 space-y-2 text-xs">
                <a href="{{ route('storefront.index') }}" class="block w-full rounded-xl bg-white/10 px-3.5 py-2.5 text-center font-bold hover:bg-white/20">
                    ← Kembali ke Toko
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-white/20 px-3.5 py-2 text-center font-semibold text-blue-200 hover:bg-white/10 cursor-pointer">
                        Keluar ({{ auth()->user()->name ?? 'Admin' }})
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="hidden lg:flex items-center justify-between border-b border-[#DCE3F2] bg-white px-6 py-3.5">
                <h1 class="text-lg font-extrabold text-[#06135E]">@yield('page_title', 'Dashboard')</h1>
                <div class="text-xs text-slate-500">
                    Showroom Pusat Tanah Abang • {{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB' }}
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 space-y-5 max-w-6xl w-full mx-auto">
                @if(session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800 space-y-1">
                        <div class="font-bold">Mohon periksa kembali data berikut:</div>
                        <ul class="list-disc pl-4">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
