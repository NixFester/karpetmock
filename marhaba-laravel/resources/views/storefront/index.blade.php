@extends('layouts.app')

@section('content')
@php
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '6281380794779');
    $waDisplay = $settings['whatsapp_display'] ?? '0813 8079 4779';
    $igUrl = $settings['instagram_url'] ?? 'https://www.instagram.com/tanahabangkarpets/';
    $igHandle = $settings['instagram_handle'] ?? '@tanahabangkarpets';
    $gmapsUrl = $settings['gmaps_embed_url'] ?? '';
    $hasAnyPricedProduct = $products->contains(fn ($p) => $p->hasPrice());

    $storePayload = [
        'whatsapp' => $waNumber,
        'orderUrl' => route('orders.store'),
        'addons' => $addons->map(fn ($a) => [
            'id' => $a->id,
            'name' => $a->name,
            'pricing_type' => $a->pricing_type,
            'rate' => $a->rate,
            'rate_label' => $a->rate_label,
            'is_free_promo' => $a->is_free_promo,
        ])->values(),
        'products' => $products->map(fn ($p) => [
            'id' => $p->id,
            'sku' => $p->sku,
            'name' => $p->name,
            'category_name' => $p->category?->name,
            'badge' => $p->badge,
            'image_path' => $p->image_path,
            'unit_type' => $p->unit_type,
            'unit_label' => $p->unitLabel(),
            'calc_mode' => $p->calcMode(),
            'unit_step_m' => $p->unitStepMeters(),
            'has_price' => $p->hasPrice(),
            'price_retail' => $p->price_retail,
            'price_reseller' => $p->price_reseller,
            'min_reseller_qty' => $p->min_reseller_qty,
            'wa_inquiry_url' => $p->buildWhatsappInquiryUrl($waNumber),
            'thickness' => $p->thickness,
            'material' => $p->material,
            'origin' => $p->origin,
            'stock_status' => $p->stock_status,
            'standard_sizes_json' => $p->standard_sizes_json,
            'advisor_tags_json' => $p->advisor_tags_json,
        ])->values(),
    ];
@endphp

<script id="marhaba-store-data" type="application/json">{!! json_encode($storePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

<!-- LUXURY ATELIER SILK-CURTAIN INTRO (HOMEPAGE ONLY, 1x PER SESSION OR ?intro=1) -->
<div id="mk-intro-curtain" class="no-print fixed inset-0 z-[60] flex items-center justify-center overflow-hidden select-none cursor-pointer" aria-hidden="true">
    <div data-intro-left class="intro-gpu-layer absolute inset-y-0 left-0 w-1/2 bg-[#04081E] border-r border-[#D6B26E]/25"></div>
    <div data-intro-right class="intro-gpu-layer absolute inset-y-0 right-0 w-1/2 bg-[#04081E] border-l border-[#D6B26E]/25"></div>
    <div data-intro-chrome class="intro-atelier-glow intro-gpu-layer absolute inset-0 pointer-events-none"></div>
    <div data-intro-seam class="intro-gpu-layer absolute inset-y-0 left-1/2 w-px -translate-x-1/2 bg-gradient-to-b from-transparent via-[#D6B26E]/55 to-transparent pointer-events-none"></div>

    <!-- Subtle Champagne-Gold Atelier Corner Framing -->
    <div data-intro-chrome class="intro-gpu-layer pointer-events-none absolute inset-5 sm:inset-8 border border-[#D6B26E]/20 rounded-3xl"></div>

    <!-- Centered Brand Crest -->
    <div data-intro-center class="intro-gpu-layer relative z-10 flex flex-col items-center text-center px-6 max-w-md">
        <div data-intro-logo class="intro-gpu-layer relative p-1.5 rounded-full ring-1 ring-[#D6B26E]/50 bg-[#04081E]">
            <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" class="h-16 w-16 sm:h-20 sm:w-20 rounded-full object-cover ring-1 ring-white/25" />
        </div>

        <div class="mt-5 overflow-hidden py-1">
            <div data-intro-title class="intro-gpu-layer font-editorial text-3xl sm:text-4xl font-semibold tracking-tight text-white">
                {{ $settings['store_name'] ?? 'Marhaba Karpet' }}
            </div>
        </div>

        <div data-intro-rule class="intro-gpu-layer mt-2.5 h-px w-48 sm:w-64 origin-center intro-gold-hairline"></div>

        <div data-intro-sub class="intro-gpu-layer mt-3.5 space-y-1.5">
            <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.28em] text-[#E8CF96]">
                Oriental Rugs &amp; Carpets • Binaan Al-Barkat
            </div>
            <div class="text-[10px] uppercase tracking-[0.22em] text-slate-400">
                Tanah Abang • Jakarta Pusat
            </div>
        </div>

        <div data-intro-hint class="intro-gpu-layer mt-7 text-[10px] uppercase tracking-[0.2em] text-slate-500">
            Ketuk layar untuk lewati
        </div>
    </div>
</div>
<script>
    (function () {
        var el = document.getElementById('mk-intro-curtain');
        if (!el) return;
        var force = new URLSearchParams(window.location.search).get('intro') === '1';
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var seen = false;
        try { seen = sessionStorage.getItem('mk_intro_seen') === '1'; } catch (e) {}
        if (reduced || (seen && !force)) {
            el.style.display = 'none';
        }
    })();
</script>

<!-- 1. MODERN ARCHITECTURAL HERO -->
<section id="top" class="mx-auto max-w-6xl px-3 sm:px-4 pt-3 sm:pt-5">
    <div class="relative overflow-hidden rounded-[28px] sm:rounded-[36px] bg-[#050A24] text-white shadow-[0_24px_60px_-20px_rgba(5,10,36,0.55)]">
        <!-- Full-bleed Showroom Backdrop + Cinematic Scrim -->
        <img src="{{ asset('images/ig/DRgl__akpe0_1.jpg') }}"
             alt="Showroom Marhaba Karpet Tanah Abang"
             data-hero-bg
             class="intro-gpu-layer absolute inset-0 h-full w-full object-cover object-center opacity-35 scale-105" />
        <div class="absolute inset-0 bg-gradient-to-b from-[#050A24]/90 via-[#050A24]/82 to-[#050A24]/95 lg:bg-gradient-to-r lg:from-[#050A24]/95 lg:via-[#050A24]/82 lg:to-[#050A24]/45"></div>
        <div class="hero-radial-glow absolute inset-0 pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center px-5 py-8 sm:p-10 lg:p-12">
            <!-- Left Editorial Copy -->
            <div class="lg:col-span-7 space-y-5">
                <div data-hero-stagger class="inline-flex items-center gap-2 rounded-full glass-surface px-3.5 py-1.5 text-[11px] font-semibold text-blue-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Binaan Al-Barkat • Buka Setiap Hari 06.00 – 20.00 WIB</span>
                </div>

                <h1 data-hero-stagger class="font-display text-[2rem] sm:text-5xl lg:text-[3.25rem] font-extrabold leading-[1.07] tracking-tight">
                    <span class="text-white">{{ $settings['store_name'] ?? 'Marhaba Karpet' }}.</span>
                    <span class="block mt-1 text-blue-200/90 font-bold text-[1.45rem] sm:text-[2.15rem] lg:text-[2.35rem] leading-tight">
                        Supplier Reseller, Karpet Masjid &amp; Kantor.
                    </span>
                </h1>

                <p data-hero-stagger class="text-sm sm:text-[15px] text-slate-300 leading-relaxed max-w-xl">
                    {{ $settings['store_profile'] ?? 'Kami binaan Al-Barkat dan khusus untuk yang mau jual lagi (reseller) serta produk berkualitas karpet masjid, kantor, dan permadani.' }}
                </p>

                <div data-hero-stagger class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                    <a href="#katalog"
                       class="btn-shimmer inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-extrabold text-[#050A24] shadow-lg hover:bg-blue-50 transition">
                        <span>Jelajahi Koleksi</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet (Binaan Al-Barkat), saya tertarik gabung reseller / tanya harga grosir karpet.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0000FE] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#0000FE]/30 hover:bg-[#0D25C9] transition">
                        <span>Daftar Reseller WA</span>
                        <span class="text-xs text-blue-200 font-semibold">({{ $waDisplay }})</span>
                    </a>
                </div>
            </div>

            <!-- Right Asymmetric Editorial Bento Collage -->
            <div class="lg:col-span-5">
                <div class="grid grid-cols-2 gap-3 items-end">
                    <div data-hero-card data-hero-float="1" class="intro-gpu-layer group relative overflow-hidden rounded-2xl border border-white/15 bg-slate-900 shadow-xl aspect-[3/4]">
                        <img src="{{ asset('images/ig/DZT4AZsx_el_1.jpg') }}" alt="Karpet Masjid Turki Marhaba Karpet" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#050A24]/95 via-[#050A24]/45 to-transparent p-3">
                            <span class="inline-block rounded-full bg-[#050A24]/85 border border-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white">Karpet Masjid Turki</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div data-hero-card data-hero-float="2" class="intro-gpu-layer group relative overflow-hidden rounded-2xl border border-white/15 bg-slate-900 shadow-xl aspect-[4/4]">
                            <img src="{{ asset('images/ig/DgL6ailTKVb_1.webp') }}" alt="Permadani Persia Impor Marhaba Karpet" class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#050A24]/95 via-[#050A24]/45 to-transparent p-3">
                                <span class="inline-block rounded-full bg-[#050A24]/85 border border-white/15 px-2.5 py-0.5 text-[10px] font-bold text-white">Permadani Impor</span>
                            </div>
                        </div>

                        <div data-hero-card data-hero-float="3" class="intro-gpu-layer rounded-2xl bg-[#0B143D]/90 border border-[#D6B26E]/30 p-3.5 text-xs space-y-1 shadow-lg">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-[#F6D37A]">FREE ONGKIR</span>
                                <img src="{{ asset('images/logo.jpg') }}" alt="MK" class="h-6 w-6 rounded-md ring-1 ring-white/25" />
                            </div>
                            <div class="text-[11px] font-semibold text-white">Seluruh Indonesia</div>
                            <div class="text-[10px] text-slate-300">Gratis obras, setting &amp; bonus sajadah imam*</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Minimalist Architectural Trust Strip -->
    <div data-reveal-group class="mt-4 grid grid-cols-2 lg:grid-cols-4 gap-px overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-200/80 shadow-xs">
        <div data-reveal-item class="bg-white p-3.5 sm:p-4 flex items-start gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#F0F4FF] text-[#0000FE]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9Z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-extrabold text-[#050A24]">Binaan Al-Barkat</div>
                <div class="text-[11px] text-slate-500">Khusus reseller &amp; jual lagi</div>
            </div>
        </div>

        <div data-reveal-item class="bg-white p-3.5 sm:p-4 flex items-start gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-extrabold text-[#050A24]">Free Ongkir</div>
                <div class="text-[11px] text-slate-500">Kirim seluruh Indonesia</div>
            </div>
        </div>

        <div data-reveal-item class="bg-white p-3.5 sm:p-4 flex items-start gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#F0F4FF] text-[#0000FE]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-extrabold text-[#050A24]">06.00 – 20.00 WIB</div>
                <div class="text-[11px] text-slate-500">Buka setiap hari (6 pagi–8 malam)</div>
            </div>
        </div>

        <div data-reveal-item class="bg-white p-3.5 sm:p-4 flex items-start gap-3">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#FDF8EC] text-[#9A6E1B]">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-xs font-extrabold text-[#050A24]">Hanya 1 Showroom</div>
                <div class="text-[11px] text-slate-500">Tanah Abang, Jakarta Pusat</div>
            </div>
        </div>
    </div>
</section>

<!-- 2. KATALOG PRODUK + TOGGLE ECER VS RESELLER -->
<section id="katalog" class="mx-auto max-w-6xl px-4 py-10 sm:py-14">
    <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#0000FE]">Katalog Resmi • Foto Real Showroom</span>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#050A24] mt-1">Koleksi Karpet Masjid, Kantor &amp; Permadani</h2>
            @if($hasAnyPricedProduct)
                <p class="mt-1 text-sm text-slate-500">Geser mode harga untuk membandingkan harga satuan dan <strong class="text-slate-800">Harga Reseller (Jual Lagi)</strong>.</p>
            @else
                <p class="mt-1 text-sm text-slate-500">Pilih koleksi karpet favorit Anda lalu klik <strong class="text-slate-800">Tanya Harga via WA</strong> untuk penawaran ecer maupun grosir reseller.</p>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 self-start">
            <a href="{{ route('catalogue.magazine') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 rounded-2xl border border-[#D6B26E]/60 bg-[#FDF8EC] px-4 py-2.5 text-xs font-extrabold text-[#7D5711] hover:bg-[#F7EBCF] transition">
                <span>Lihat Katalog Majalah</span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
            </a>

            @if($hasAnyPricedProduct)
                <!-- Apple-style Segmented Price Mode Toggle -->
                <div class="inline-flex rounded-2xl border border-slate-200/80 bg-slate-100/80 p-1 self-start">
                    <button type="button" data-global-buyer-mode="retail" class="rounded-xl bg-[#050A24] px-4 py-2 text-xs font-bold text-white shadow-sm transition cursor-pointer">
                        Harga Ecer / Proyek
                    </button>
                    <button type="button" data-global-buyer-mode="reseller" class="rounded-xl px-4 py-2 text-xs font-bold text-slate-600 hover:text-[#050A24] transition cursor-pointer">
                        Harga Reseller (Jual Lagi)
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Search & Category Pills -->
    <div class="mt-6 flex flex-col gap-3">
        <div class="relative">
            <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z"/></svg>
            <input type="search" id="catalog-search" placeholder="Cari motif, karpet masjid, musholla kantor, permadani, sajadah..."
                   class="w-full rounded-2xl border border-slate-200/90 bg-white pl-11 pr-4 py-3 text-sm shadow-xs focus:border-[#0000FE] focus:outline-none" />
        </div>

        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" role="tablist">
            <button type="button" data-category-pill="all" class="shrink-0 rounded-full border border-[#050A24] bg-[#050A24] px-4 py-2 text-xs font-bold text-white transition cursor-pointer">
                Semua ({{ $products->count() }})
            </button>
            @foreach($categories as $category)
                <button type="button" data-category-pill="{{ $category->slug }}" class="shrink-0 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600 hover:border-slate-400 transition cursor-pointer">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Editorial 2-Col Mobile / 4-Col Desktop Product Grid -->
    <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-5" id="catalog-grid">
        @foreach($products as $product)
            <article data-product-card
                     data-category="{{ $product->category?->slug }}"
                     data-search="{{ $product->name }} {{ $product->category?->name }} {{ $product->material }} {{ $product->description }}"
                     data-has-price="{{ $product->hasPrice() ? '1' : '0' }}"
                     data-price-retail="{{ $product->price_retail }}"
                     data-price-reseller="{{ $product->price_reseller }}"
                     data-unit-label="{{ $product->unitLabel() }}"
                     data-min-reseller="{{ $product->min_reseller_qty }}"
                     class="card-modern flex flex-col overflow-hidden rounded-2xl">
                <a href="{{ route('storefront.product', ['product' => $product->slug]) }}" class="relative block aspect-[4/5] bg-slate-100 overflow-hidden group">
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                    @if($product->badge)
                        <span class="absolute top-2.5 left-2.5 rounded-full bg-[#050A24]/80 backdrop-blur-md px-2.5 py-1 text-[10px] font-bold text-white ring-1 ring-white/15">
                            {{ $product->badge }}
                        </span>
                    @endif
                </a>

                <div class="flex flex-1 flex-col justify-between p-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#0D25C9] truncate">{{ $product->category?->name }}</span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold shrink-0 {{ $product->stock_status === 'Tersedia' ? 'text-emerald-700' : ($product->stock_status === 'Pre-Order' ? 'text-amber-700' : 'text-red-600') }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $product->stock_status === 'Tersedia' ? 'bg-emerald-500' : ($product->stock_status === 'Pre-Order' ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                                {{ $product->stock_status }}
                            </span>
                        </div>
                        <h3 class="mt-1 text-xs sm:text-sm font-bold text-slate-900 leading-snug line-clamp-2">
                            <a href="{{ route('storefront.product', ['product' => $product->slug]) }}" class="hover:text-[#0000FE] transition">{{ $product->name }}</a>
                        </h3>
                        <p class="mt-1 text-[11px] text-slate-500 line-clamp-1">{{ $product->thickness }} • {{ $product->material }}</p>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-slate-100 space-y-2.5">
                        @if($product->hasPrice())
                            <div>
                                <span data-card-mode-tag class="inline-block rounded-full border border-[#DDE5FF] bg-[#F0F4FF] px-2 py-0.5 text-[10px] font-bold text-[#0D25C9]">
                                    Harga Eceran / Satuan
                                </span>
                                <div data-card-active-price class="mt-1 text-sm sm:text-base font-extrabold text-[#050A24] tracking-tight">
                                    {{ \App\Models\Product::formatRupiah($product->price_retail) }} / {{ $product->unitLabel() }}
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    Reseller: <strong class="text-slate-700">{{ \App\Models\Product::formatRupiah($product->price_reseller) }}</strong>
                                </div>
                            </div>

                            <button type="button" data-open-calc="{{ $product->id }}"
                                    @disabled($product->stock_status === 'Habis')
                                    class="w-full rounded-xl bg-[#050A24] py-2.5 px-3 text-xs font-bold text-white hover:bg-[#0000FE] disabled:bg-slate-300 transition cursor-pointer">
                                {{ $product->stock_status === 'Habis' ? 'Stok Habis' : 'Hitung & Buat Nota' }}
                            </button>
                        @else
                            <div>
                                <span class="inline-block rounded-full border border-[#DDE5FF] bg-[#F0F4FF] px-2 py-0.5 text-[10px] font-bold text-[#0D25C9]">
                                    Info Harga &amp; Stok
                                </span>
                                <div class="mt-1 text-sm sm:text-base font-extrabold text-[#050A24] tracking-tight">
                                    Hubungi Admin
                                </div>
                                <div class="text-[10px] text-slate-500">
                                    Tanya harga ecer &amp; reseller via WA
                                </div>
                            </div>

                            @if($product->stock_status === 'Habis')
                                <button type="button" disabled class="w-full rounded-xl bg-slate-300 py-2.5 px-3 text-xs font-bold text-white">
                                    Stok Habis
                                </button>
                            @else
                                <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="flex w-full items-center justify-center rounded-xl bg-[#168A45] py-2.5 px-3 text-xs font-bold text-white hover:bg-[#116E36] transition">
                                    Tanya Harga via WA
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div id="catalog-more-wrap" class="mt-6 flex justify-center">
        <button type="button" id="catalog-show-more-btn"
                class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-extrabold text-[#050A24] shadow-xs hover:border-[#0000FE] hover:text-[#0000FE] transition cursor-pointer">
            Selengkapnya
        </button>
    </div>

    <div id="catalog-empty-state" class="hidden mt-6 rounded-2xl border border-slate-200 bg-white p-10 text-center">
        <div class="text-base font-bold text-slate-800">Karpet belum ditemukan</div>
        <p class="mt-1 text-xs text-slate-500">Coba kata kunci lain atau pilih tab "Semua".</p>
    </div>
</section>

<!-- 3. PROGRAM RESELLER & GROSIR BINAAN AL-BARKAT (NO ADMIN/LOGIN LINKS) -->
<section id="reseller" class="mx-auto max-w-6xl px-4 py-4">
    <div data-reveal class="relative overflow-hidden rounded-[28px] sm:rounded-[34px] bg-[#050A24] p-6 sm:p-10 text-white shadow-xl">
        <div class="hero-radial-glow absolute inset-0 pointer-events-none"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <span class="inline-block rounded-full bg-[#C99A3B] px-3 py-1 text-[11px] font-extrabold text-[#050A24] uppercase tracking-wide">
                    Khusus Yang Mau Jual Lagi (Mitra Reseller)
                </span>
                <h2 class="font-display text-2xl sm:text-4xl font-extrabold leading-tight">
                    Program Reseller Marhaba Karpet <span class="text-blue-300">(Binaan Al-Barkat)</span>
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed max-w-2xl">
                    Dapatkan harga grosir langsung dari showroom pusat Tanah Abang untuk dijual kembali ke masjid, kantor, maupun pembeli rumah tangga di kota Anda. Didukung stok impor Turki &amp; Persia siap kirim dan layanan <strong class="text-white">Free Ongkir Seluruh Indonesia</strong>.
                </p>

                <div data-reveal-group class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 text-xs">
                    <div data-reveal-item class="glass-surface rounded-2xl p-4 space-y-1">
                        <div class="font-extrabold text-[#F6D37A]">Margin Jual Lagi</div>
                        <p class="text-slate-300 leading-relaxed">Harga grosir khusus mitra reseller binaan Al-Barkat.</p>
                    </div>
                    <div data-reveal-item class="glass-surface rounded-2xl p-4 space-y-1">
                        <div class="font-extrabold text-[#F6D37A]">Gratis Obras &amp; Pasang</div>
                        <p class="text-slate-300 leading-relaxed">Free antar sampel, obras keliling, setting &amp; sajadah imam.</p>
                    </div>
                    <div data-reveal-item class="glass-surface rounded-2xl p-4 space-y-1">
                        <div class="font-extrabold text-[#F6D37A]">Free Ongkir Indonesia</div>
                        <p class="text-slate-300 leading-relaxed">Pengiriman aman ke seluruh provinsi tanpa biaya kirim.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-3">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet (Binaan Al-Barkat), saya mau daftar jadi reseller / minta pricelist grosir untuk jual lagi.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="cta-pulse-wa flex items-center justify-center rounded-full bg-[#168A45] py-3.5 px-6 text-sm font-extrabold text-white shadow-lg hover:bg-[#116E36] transition">
                    Daftar Reseller via WhatsApp
                </a>
                <a href="#bantu-pilih"
                   class="flex items-center justify-center rounded-full glass-surface py-3.5 px-6 text-xs font-bold text-white hover:bg-white/15 transition">
                    Konsultasi Stok &amp; Rekomendasi →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. BANTU PILIH KARPET (ZERO-API SMART HELPER) -->
<section id="bantu-pilih" class="mx-auto max-w-6xl px-4 py-10 sm:py-14">
    <div data-reveal class="rounded-[28px] border border-slate-200/80 bg-white p-5 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0000FE]">Panduan Cepat 3 Langkah</span>
                <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#050A24] mt-1">Bantu Pilih Karpet &amp; Konsultasi WhatsApp</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih kebutuhan Anda untuk langsung melihat rekomendasi terbaik dan kirim ringkasannya ke WhatsApp.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="space-y-2.5">
                <div class="text-xs font-extrabold text-slate-800"><span class="text-[#0000FE] mr-1">01</span> Kebutuhan / Ruangan</div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" data-advisor-step="room" data-advisor-value="masjid" class="rounded-full border border-[#050A24] bg-[#050A24] px-3.5 py-1.5 text-xs font-bold text-white cursor-pointer">Masjid / Musholla</button>
                    <button type="button" data-advisor-step="room" data-advisor-value="kantor" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Kantor / Rapat</button>
                    <button type="button" data-advisor-step="room" data-advisor-value="rumah" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Rumah / Tamu</button>
                    <button type="button" data-advisor-step="room" data-advisor-value="reseller" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Stok Reseller</button>
                </div>
            </div>

            <div class="space-y-2.5">
                <div class="text-xs font-extrabold text-slate-800"><span class="text-[#0000FE] mr-1">02</span> Perkiraan Luas / Skala</div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" data-advisor-step="size" data-advisor-value="kecil" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Kecil (&lt; 6 m²)</button>
                    <button type="button" data-advisor-step="size" data-advisor-value="sedang" class="rounded-full border border-[#050A24] bg-[#050A24] px-3.5 py-1.5 text-xs font-bold text-white cursor-pointer">Sedang (6–20 m²)</button>
                    <button type="button" data-advisor-step="size" data-advisor-value="besar" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Besar / Grosir (&gt; 20 m²)</button>
                </div>
            </div>

            <div class="space-y-2.5">
                <div class="text-xs font-extrabold text-slate-800"><span class="text-[#0000FE] mr-1">03</span> Prioritas Pilihan</div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" data-advisor-step="budget" data-advisor-value="ekonomis" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Ekonomis / Grosir</button>
                    <button type="button" data-advisor-step="budget" data-advisor-value="nyaman" class="rounded-full border border-[#050A24] bg-[#050A24] px-3.5 py-1.5 text-xs font-bold text-white cursor-pointer">Nyaman &amp; Tebal</button>
                    <button type="button" data-advisor-step="budget" data-advisor-value="premium" class="rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 cursor-pointer">Impor Premium</button>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-[#DDE5FF] bg-[#F6F8FE] p-4 sm:p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs">
                    <span class="font-extrabold text-[#050A24]">Rekomendasi Terpilih: </span>
                    <span id="advisor-summary-text" class="text-slate-600"></span>
                </div>
                <a id="advisor-wa-btn" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center rounded-full bg-[#168A45] px-4 py-2 text-xs font-extrabold text-white hover:bg-[#116E36] transition">
                    Kirim Konsultasi ke WhatsApp
                </a>
            </div>
            <div id="advisor-cards" class="grid grid-cols-1 md:grid-cols-3 gap-3"></div>
        </div>
    </div>
</section>

<!-- 5. HASIL PEMASANGAN & GALERI INSTAGRAM -->
<section id="galeri-ig" class="mx-auto max-w-6xl px-4 py-8 space-y-12">
    <div>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0000FE]">Portofolio Lapangan</span>
        <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#050A24] mt-1">Hasil Pemasangan &amp; Gudang Tanah Abang</h2>
        <div data-reveal-group class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($portfolioItems as $item)
                <article data-reveal-item class="card-modern overflow-hidden rounded-2xl">
                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="h-48 w-full object-cover" loading="lazy" />
                    <div class="p-4">
                        <span class="inline-block rounded-full bg-[#F0F4FF] px-2.5 py-0.5 text-[10px] font-bold text-[#0D25C9]">{{ $item->category_label }}</span>
                        <h3 class="mt-2 text-sm font-bold text-slate-900">{{ $item->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ $item->summary }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <div>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0000FE]">Instagram {{ $igHandle }}</span>
                <h2 class="font-display text-2xl font-extrabold text-[#050A24] mt-1">Galeri Motif Terbaru ({{ $settings['instagram_followers'] ?? '14.400+' }} Followers)</h2>
            </div>
            <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-[#050A24] hover:border-[#0000FE] hover:text-[#0000FE] transition">
                Buka Instagram {{ $igHandle }} →
            </a>
        </div>

        <div data-reveal-group class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
            @foreach($instagramPosts as $post)
                <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer"
                   data-reveal-item
                   class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs">
                    <img src="{{ asset($post->image_path) }}" alt="Instagram {{ $igHandle }} {{ $post->shortcode }}" class="aspect-square w-full object-cover group-hover:scale-105 transition duration-500" loading="lazy" />
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#050A24]/90 via-[#050A24]/30 to-transparent p-3 text-white">
                        <div class="text-[10px] font-bold">{{ $post->is_video ? 'Video Reels' : 'Foto Produk' }} • {{ $post->posted_at?->format('d M Y') }}</div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 6. SHOWROOM TUNGGAL & GOOGLE MAPS EMBED -->
<section id="showroom" class="mx-auto max-w-6xl px-4 py-10">
    <div class="rounded-[28px] border border-slate-200/80 bg-white p-5 sm:p-8 shadow-xs grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div data-reveal class="lg:col-span-5 space-y-4">
            <span class="inline-block rounded-full bg-[#F0F4FF] px-3 py-1 text-[11px] font-extrabold text-[#0D25C9]">
                {{ $settings['branch_policy'] ?? 'Hanya 1 Showroom Pusat (Tidak Buka Cabang Lain)' }}
            </span>
            <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-[#050A24]">Kunjungi Showroom Pusat Tanah Abang</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                Kami hanya memiliki <strong class="text-slate-900">satu toko resmi (tidak membuka cabang lain)</strong> untuk menjaga keaslian produk impor Turki &amp; Persia serta harga grosir reseller terbaik.
            </p>

            <dl class="space-y-3 rounded-2xl border border-slate-200/80 bg-[#FAFAFC] p-4 text-xs">
                <div>
                    <dt class="font-bold text-[#050A24]">Alamat Lengkap</dt>
                    <dd class="mt-0.5 text-slate-600">{{ $settings['address'] ?? '' }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-[#050A24]">Jam Operasional</dt>
                    <dd class="mt-0.5 text-slate-700 font-semibold">{{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB (Buka Setiap Hari)' }} (6 Pagi – 8 Malam)</dd>
                </div>
                <div>
                    <dt class="font-bold text-[#050A24]">Layanan Pengiriman</dt>
                    <dd class="mt-0.5 font-bold text-emerald-700">{{ $settings['shipping_policy'] ?? 'Free Ongkir Seluruh Indonesia' }}</dd>
                </div>
                <div>
                    <dt class="font-bold text-[#050A24]">Domain &amp; Kontak Resmi</dt>
                    <dd class="mt-0.5 text-slate-600">
                        {{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }} / {{ $settings['domain_secondary'] ?? 'karpetmarhaba.id' }} • WA {{ $waDisplay }}
                    </dd>
                </div>
            </dl>

            <div class="flex flex-wrap gap-2.5">
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet, saya ingin berkunjung ke showroom Tanah Abang / minta tim bawa sampel karpet.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center rounded-full bg-[#168A45] px-5 py-3 text-xs font-extrabold text-white hover:bg-[#116E36] transition">
                    Hubungi WhatsApp ({{ $waDisplay }})
                </a>
                <a href="{{ $igUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-[#050A24] hover:border-[#0000FE] hover:text-[#0000FE] transition">
                    Instagram {{ $igHandle }}
                </a>
            </div>
        </div>

        <div data-reveal class="lg:col-span-7">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-xs">
                <iframe
                    src="{{ $gmapsUrl }}"
                    class="h-[320px] sm:h-[420px] w-full"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"
                    title="Lokasi Showroom Marhaba Karpet Tanah Abang"></iframe>
            </div>
        </div>
    </div>
</section>

@include('storefront.partials.calculator-modal')
@endsection
