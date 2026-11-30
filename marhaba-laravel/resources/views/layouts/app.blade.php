<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', ($settings['store_name'] ?? 'Marhaba Karpet').' — Reseller & Distributor Karpet Masjid, Kantor, Permadani')</title>
    <meta name="description" content="@yield('meta_description', ($settings['store_profile'] ?? 'Marhaba Karpet binaan Al-Barkat: khusus reseller & distributor karpet masjid, kantor, permadani impor Turki & Persia. Free Ongkir Seluruh Indonesia.'))" />
    <link rel="canonical" href="@yield('canonical', 'https://'.($settings['domain_primary'] ?? 'karpetmarhaba.com').request()->getPathInfo())" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="@yield('title', 'Marhaba Karpet — Binaan Al-Barkat')" />
    <meta property="og:description" content="@yield('meta_description', 'Khusus reseller & jual lagi karpet masjid, kantor, permadani berkualitas. Free Ongkir Seluruh Indonesia.')" />
    <meta property="og:image" content="{{ asset('images/logo.jpg') }}" />

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="pb-24 md:pb-0 selection:bg-[#0000FE] selection:text-white">
    <div id="scroll-progress-bar" class="no-print fixed top-0 left-0 z-50 h-[2.5px] w-full origin-left scale-x-0 bg-gradient-to-r from-[#0000FE] via-[#3B82F6] to-[#C99A3B] pointer-events-none"></div>
    @php
        $storeName = $settings['store_name'] ?? 'Marhaba Karpet';
        $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '6281380794779');
        $waDisplay = $settings['whatsapp_display'] ?? '0813 8079 4779';
        $igUrl = $settings['instagram_url'] ?? 'https://www.instagram.com/tanahabangkarpets/';
        $hours = $settings['operating_hours'] ?? '06.00 – 20.00 WIB (Buka Setiap Hari)';
        $shipping = $settings['shipping_policy'] ?? 'Free Ongkir Seluruh Indonesia';
    @endphp

    <!-- Minimalist Frosted Sticky Header (No Login / Admin Navigation) -->
    <header class="no-print sticky top-0 z-40 glass-light border-b border-slate-200/75">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('storefront.index') }}" class="flex items-center gap-3 min-w-0 group">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ $storeName }}" class="h-10 w-10 shrink-0 rounded-xl object-cover ring-1 ring-slate-900/10 shadow-xs transition group-hover:scale-105" />
                <div class="min-w-0 leading-tight">
                    <div class="truncate text-[15px] sm:text-base font-extrabold tracking-tight text-[#050A24]">{{ $storeName }}</div>
                    <div class="truncate text-[11px] font-semibold text-[#0D25C9]">Binaan Al-Barkat • Reseller & Grosir</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-[13px] font-semibold text-slate-600" aria-label="Navigasi Utama">
                <a href="{{ route('storefront.index') }}#katalog" data-nav-target="katalog" class="hover:text-[#050A24] transition">Koleksi</a>
                <a href="{{ route('storefront.index') }}#reseller" data-nav-target="reseller" class="hover:text-[#050A24] transition">Reseller</a>
                <a href="{{ route('storefront.index') }}#bantu-pilih" data-nav-target="bantu-pilih" class="hover:text-[#050A24] transition">Panduan</a>
                <a href="{{ route('storefront.index') }}#galeri-ig" data-nav-target="galeri-ig" class="hover:text-[#050A24] transition">Galeri</a>
                <a href="{{ route('storefront.index') }}#showroom" data-nav-target="showroom" class="hover:text-[#050A24] transition">Showroom</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet (Binaan Al-Barkat), saya ingin tanya stok & harga reseller.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-full bg-[#050A24] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#0000FE] transition">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span class="hidden sm:inline">WhatsApp {{ $waDisplay }}</span>
                    <span class="sm:hidden">Chat WA</span>
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Modern Obsidian Footer -->
    <footer class="no-print mt-16 bg-[#050A24] text-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:py-14 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ $storeName }}" class="h-11 w-11 rounded-xl ring-1 ring-white/20" />
                    <div>
                        <div class="text-lg font-extrabold tracking-tight">{{ $storeName }}</div>
                        <div class="text-xs text-slate-400">{{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }} • {{ $settings['domain_secondary'] ?? 'karpetmarhaba.id' }}</div>
                    </div>
                </div>
                <p class="text-xs sm:text-sm leading-relaxed text-slate-300 max-w-md">
                    {{ $settings['store_profile'] ?? '' }}
                </p>
            </div>

            <div class="md:col-span-4 space-y-2.5 text-xs text-slate-300">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Showroom Pusat</div>
                <p class="font-bold text-[#F6D37A]">{{ $settings['branch_policy'] ?? 'Hanya 1 Showroom Pusat (Tidak Buka Cabang Lain)' }}</p>
                <p class="leading-relaxed">{{ $settings['address'] ?? '' }}</p>
                <p><span class="text-white font-semibold">Jam Buka:</span> {{ $hours }} (6 pagi – 8 malam)</p>
                <p><span class="text-emerald-400 font-semibold">{{ $shipping }}</span></p>
            </div>

            <div class="md:col-span-3 space-y-3 text-xs">
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Kontak Resmi</div>
                <div class="flex flex-col gap-2.5">
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center rounded-xl bg-[#168A45] px-4 py-2.5 font-bold text-white hover:bg-[#116E36] transition">
                        WhatsApp: {{ $waDisplay }}
                    </a>
                    <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 font-semibold text-white hover:bg-white/10 transition">
                        Instagram {{ $settings['instagram_handle'] ?? '@tanahabangkarpets' }}
                    </a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} {{ $storeName }} ({{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }}). Binaan Al-Barkat.
        </div>
    </footer>

    <!-- Sleek Floating Glass Bottom Dock (Mobile) -->
    <nav class="no-print fixed inset-x-3 bottom-3 z-40 grid grid-cols-5 items-center rounded-2xl glass-light p-1.5 shadow-[0_12px_32px_-8px_rgba(5,10,36,0.22)] ring-1 ring-slate-900/10 md:hidden" aria-label="Menu Cepat Mobile">
        <a href="{{ route('storefront.index') }}#top" data-nav-target="top" class="flex flex-col items-center justify-center rounded-xl py-1.5 text-[10px] font-semibold text-slate-600 hover:text-[#050A24]">
            <svg class="h-4 w-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('storefront.index') }}#katalog" data-nav-target="katalog" class="flex flex-col items-center justify-center rounded-xl py-1.5 text-[10px] font-semibold text-slate-600 hover:text-[#050A24]">
            <svg class="h-4 w-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
            <span>Koleksi</span>
        </a>
        <a href="{{ route('storefront.index') }}#reseller" data-nav-target="reseller" class="flex flex-col items-center justify-center rounded-xl py-1.5 text-[10px] font-bold text-[#0D25C9]">
            <svg class="h-4 w-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            <span>Reseller</span>
        </a>
        <a href="{{ route('storefront.index') }}#showroom" data-nav-target="showroom" class="flex flex-col items-center justify-center rounded-xl py-1.5 text-[10px] font-semibold text-slate-600 hover:text-[#050A24]">
            <svg class="h-4 w-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            <span>Peta</span>
        </a>
        <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet, saya mau tanya karpet & harga reseller.') }}"
           target="_blank" rel="noopener noreferrer"
           class="flex flex-col items-center justify-center rounded-xl bg-[#0000FE] py-1.5 text-[10px] font-bold text-white shadow-sm">
            <svg class="h-4 w-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z"/></svg>
            <span>WhatsApp</span>
        </a>
    </nav>
</body>
</html>
