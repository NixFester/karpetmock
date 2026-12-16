<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $config['title'] }} — {{ $settings['store_name'] ?? 'Marhaba Karpet' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])

    <style>
        /* Theme Tokens */
        body.magazine-doc {
            --mag-cover-bg: #050A24;
            --mag-cover-bg-2: #0D1B5E;
            --mag-cover-text: #FFFFFF;
            --mag-cover-muted: #CBD5E1;
            --mag-cover-panel: rgba(255, 255, 255, 0.08);
            --mag-cover-border: rgba(201, 154, 59, 0.42);
            --mag-gold: #C99A3B;
            --mag-gold-soft: #F6D37A;
            --mag-page-bg: #FAF8F4;
            --mag-card-bg: #FFFFFF;
            --mag-ink: #0F172A;
            --mag-muted: #475569;
            --mag-accent: #0A24B8;
            --mag-line: rgba(15, 23, 42, 0.11);
            margin: 0;
            padding: 0;
            background: #1E2433;
            color: var(--mag-ink);
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body.magazine-doc[data-theme="ivory"] {
            --mag-cover-bg: #F6F1E6;
            --mag-cover-bg-2: #EAE0CD;
            --mag-cover-text: #0F172A;
            --mag-cover-muted: #475569;
            --mag-cover-panel: rgba(15, 23, 42, 0.05);
            --mag-cover-border: rgba(182, 137, 50, 0.48);
            --mag-gold: #B68932;
            --mag-gold-soft: #8B6214;
            --mag-page-bg: #FCFBF8;
            --mag-accent: #8B6214;
            background: #DDD8CE;
        }

        body.magazine-doc[data-theme="emerald"] {
            --mag-cover-bg: #06281E;
            --mag-cover-bg-2: #0B4030;
            --mag-cover-text: #FFFFFF;
            --mag-cover-muted: #D1FAE5;
            --mag-cover-panel: rgba(255, 255, 255, 0.08);
            --mag-cover-border: rgba(212, 175, 90, 0.45);
            --mag-gold: #D4AF5A;
            --mag-gold-soft: #F3DFB0;
            --mag-page-bg: #FAF8F4;
            --mag-accent: #0B4F3A;
            background: #16241F;
        }

        .mag-serif {
            font-family: 'Fraunces', Georgia, serif;
        }

        .mag-stack {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            padding: 84px 16px 48px;
        }

        .mag-page {
            position: relative;
            width: 210mm;
            height: 297mm;
            overflow: hidden;
            box-sizing: border-box;
            background: var(--mag-page-bg);
            color: var(--mag-ink);
            box-shadow: 0 26px 64px -18px rgba(5, 10, 36, 0.45);
            flex-shrink: 0;
        }

        .mag-cover-surface {
            background: radial-gradient(75% 55% at 85% 15%, var(--mag-cover-bg-2) 0%, var(--mag-cover-bg) 72%);
            color: var(--mag-cover-text);
        }

        .mag-gold-rule {
            background: linear-gradient(90deg, var(--mag-gold), rgba(201, 154, 59, 0.15));
        }

        .mag-dotted-leader {
            flex: 1;
            border-bottom: 1.5px dotted rgba(15, 23, 42, 0.25);
            margin: 0 8px 4px;
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            html,
            body.magazine-doc {
                width: 210mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #FFFFFF !important;
                color: var(--mag-ink) !important;
                print-color-adjust: exact !important;
                -webkit-print-color-adjust: exact !important;
            }

            body.magazine-doc * {
                print-color-adjust: exact !important;
                -webkit-print-color-adjust: exact !important;
            }

            .mag-screen-only {
                display: none !important;
            }

            .mag-stack {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                gap: 0 !important;
            }

            .mag-page {
                zoom: 1 !important;
                width: 210mm !important;
                height: 297mm !important;
                margin: 0 !important;
                box-shadow: none !important;
                page-break-after: always !important;
                break-after: page !important;
            }

            .mag-page:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }
        }
    </style>
</head>

<body class="magazine-doc" data-theme="{{ $config['theme'] }}">
    <!-- Floating Screen-Only Studio Toolbar -->
    <header class="mag-screen-only fixed top-0 inset-x-0 z-50 border-b border-white/10 bg-[#070C20]/92 backdrop-blur-md text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2.5">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" class="h-8 w-8 rounded-lg ring-1 ring-white/20 shrink-0" />
                <div class="min-w-0 leading-tight">
                    <div class="truncate text-xs sm:text-sm font-extrabold">{{ $config['title'] }}</div>
                    <div class="text-[11px] text-slate-300">Total {{ $totalPages }} Halaman A4 &bull; {{ $totalProducts }} Koleksi Produk</div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @auth
                    <a href="{{ route('admin.catalogue.index') }}"
                       class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition">
                        Ubah Pengaturan Katalog
                    </a>
                @else
                    <a href="{{ route('storefront.index') }}"
                       class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition">
                        &larr; Kembali ke Toko
                    </a>
                @endauth

                <button type="button" id="mag-copy-url-btn"
                        class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-white/20 transition cursor-pointer">
                    Salin Link
                </button>

                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Admin Marhaba Karpet, saya ingin konsultasi mengenai katalog: '.$config['title'].' ('.$config['edition'].').') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="rounded-full bg-[#168A45] px-3.5 py-1.5 text-xs font-bold text-white hover:bg-[#116E36] transition">
                    Kirim via WhatsApp
                </a>

                <button type="button" id="mag-print-btn"
                        class="rounded-full bg-[#C99A3B] px-4 py-1.5 text-xs font-extrabold text-[#050A24] hover:bg-[#E0B152] transition cursor-pointer shadow-sm">
                    Cetak / Simpan PDF (A4)
                </button>
            </div>
        </div>
    </header>

    <!-- A4 Magazine Pages Stack -->
    <main class="mag-stack" id="mag-pages-stack">
        @foreach($pages as $page)
            @if($page['type'] === 'cover')
                <!-- ============================================================ -->
                <!-- PAGE: SAMPUL DEPAN (FULL-BLEED A4)                           -->
                <!-- ============================================================ -->
                <article class="mag-page mag-cover-surface flex flex-col justify-between p-[14mm]">
                    <!-- Inner Architectural Gold Hairline Frame -->
                    <div class="pointer-events-none absolute inset-[8mm] border" style="border-color: var(--mag-cover-border);"></div>

                    <!-- Masthead -->
                    <div class="relative z-10 flex items-center justify-between gap-4 border-b pb-4" style="border-color: var(--mag-cover-border);">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" loading="eager" decoding="sync"
                                 class="h-11 w-11 rounded-xl object-cover ring-1" style="border-color: var(--mag-cover-border);" />
                            <div class="leading-tight">
                                <div class="text-[11px] font-extrabold uppercase tracking-[0.26em]" style="color: var(--mag-gold-soft);">
                                    {{ strtoupper($settings['store_name'] ?? 'MARHABA KARPET') }}
                                </div>
                                <div class="text-[10px] tracking-[0.18em] uppercase" style="color: var(--mag-cover-muted);">
                                    Binaan Al-Barkat &bull; Tanah Abang, Jakarta
                                </div>
                            </div>
                        </div>

                        <div class="rounded-full border px-3.5 py-1 text-[10px] font-bold uppercase tracking-[0.2em]"
                             style="border-color: var(--mag-cover-border); background: var(--mag-cover-panel); color: var(--mag-gold-soft);">
                            {{ $config['edition'] }}
                        </div>
                    </div>

                    <!-- Headline & Asymmetric 3-Photo Luxury Collage -->
                    <div class="relative z-10 my-auto py-4 space-y-5">
                        <div class="space-y-3">
                            <div class="text-[10px] font-bold uppercase tracking-[0.28em]" style="color: var(--mag-gold-soft);">
                                Katalog Resmi &bull; Lookbook Koleksi
                            </div>
                            <h1 class="mag-serif text-[36pt] font-semibold leading-[1.06] tracking-tight">
                                {{ $config['title'] }}
                            </h1>
                            <div class="h-[2px] w-28 mag-gold-rule"></div>
                            <p class="text-[11pt] leading-relaxed max-w-[145mm]" style="color: var(--mag-cover-muted);">
                                {{ $config['subtitle'] }}
                            </p>

                            @if($config['recipient'])
                                <div class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-[10pt]"
                                     style="border-color: var(--mag-cover-border); background: var(--mag-cover-panel);">
                                    <span class="uppercase tracking-wider text-[8.5pt] font-bold" style="color: var(--mag-gold-soft);">Disiapkan Khusus Untuk:</span>
                                    <strong class="font-bold">{{ $config['recipient'] }}</strong>
                                </div>
                            @endif
                        </div>

                        @if($coverProducts->isNotEmpty())
                            @php
                                $c0 = $coverProducts->get(0);
                                $c1 = $coverProducts->get(1);
                                $c2 = $coverProducts->get(2);
                            @endphp
                            <div class="grid grid-cols-12 gap-3 h-[126mm]">
                                @if($c0)
                                    <div class="{{ $c1 ? 'col-span-7' : 'col-span-12' }} relative overflow-hidden rounded-2xl border" style="border-color: var(--mag-cover-border);">
                                        <img src="{{ asset($c0->image_path) }}" alt="{{ $c0->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/35 to-transparent p-3.5 text-white">
                                            <div class="text-[8pt] font-bold uppercase tracking-[0.2em] text-[#F6D37A]">Pilihan Utama</div>
                                            <div class="mag-serif text-[12pt] font-semibold leading-snug line-clamp-1">{{ $c0->name }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if($c1)
                                    <div class="col-span-5 flex flex-col gap-3">
                                        <div class="relative flex-1 overflow-hidden rounded-2xl border" style="border-color: var(--mag-cover-border);">
                                            <img src="{{ asset($c1->image_path) }}" alt="{{ $c1->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-2.5 text-white">
                                                <div class="text-[8.5pt] font-bold leading-tight line-clamp-1">{{ $c1->name }}</div>
                                            </div>
                                        </div>
                                        @if($c2)
                                            <div class="relative flex-1 overflow-hidden rounded-2xl border" style="border-color: var(--mag-cover-border);">
                                                <img src="{{ asset($c2->image_path) }}" alt="{{ $c2->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-2.5 text-white">
                                                    <div class="text-[8.5pt] font-bold leading-tight line-clamp-1">{{ $c2->name }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Cover Footer Strip -->
                    <div class="relative z-10 flex items-center justify-between gap-4 border-t pt-3.5 text-[8.5pt]" style="border-color: var(--mag-cover-border); color: var(--mag-cover-muted);">
                        <div class="font-semibold">
                            Impor Turki &amp; Persia &bull; Gratis Obras &amp; Setting &bull; <span style="color: var(--mag-gold-soft);">Free Ongkir Seluruh Indonesia</span>
                        </div>
                        <div class="text-right font-bold" style="color: var(--mag-cover-text);">
                            WA {{ $waDisplay }} &bull; {{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }}
                        </div>
                    </div>
                </article>

            @elseif($page['type'] === 'toc')
                <!-- ============================================================ -->
                <!-- PAGE: PENGANTAR KURATOR & DAFTAR ISI                         -->
                <!-- ============================================================ -->
                <article class="mag-page flex flex-col justify-between p-[14mm]">
                    <!-- Running Header -->
                    <div class="flex items-center justify-between border-b pb-2.5 text-[8pt] uppercase tracking-[0.2em]" style="border-color: var(--mag-line); color: var(--mag-muted);">
                        <span class="font-bold" style="color: var(--mag-accent);">{{ strtoupper($settings['store_name'] ?? 'MARHABA KARPET') }} &mdash; KATALOG KOLEKSI</span>
                        <span>{{ $config['edition'] }}</span>
                    </div>

                    <!-- Main 2-Column Editorial Spread -->
                    <div class="my-auto grid grid-cols-12 gap-8 py-4 items-stretch">
                        <!-- Left Column: Curator Letter & Heritage Highlights -->
                        <div class="col-span-5 flex flex-col justify-between space-y-5 border-r pr-6" style="border-color: var(--mag-line);">
                            <div class="space-y-3">
                                <div class="text-[8.5pt] font-extrabold uppercase tracking-[0.24em]" style="color: var(--mag-gold);">
                                    Kata Pengantar Kurator
                                </div>
                                <h2 class="mag-serif text-[22pt] font-semibold leading-tight">
                                    Kualitas Showroom Pusat dalam Setiap Helai.
                                </h2>
                                <div class="h-[2px] w-16 mag-gold-rule"></div>
                                <p class="text-[9.5pt] leading-[1.65]" style="color: var(--mag-muted);">
                                    @if($config['intro_note'])
                                        {{ $config['intro_note'] }}
                                    @else
                                        Selamat datang di edisi kurasi resmi {{ $settings['store_name'] ?? 'Marhaba Karpet' }} (Binaan Al-Barkat). Setiap koleksi kami hadirkan langsung dari showroom pusat di Tanah Abang, mengutamakan kerapatan benang, kenyamanan sujud, serta ketahanan motif untuk masjid, musholla kantor, hunian, maupun mitra reseller di seluruh Nusantara.
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-2xl border p-4 space-y-2.5 text-[8.5pt]" style="border-color: var(--mag-line); background: var(--mag-card-bg);">
                                <div class="text-[8pt] font-extrabold uppercase tracking-[0.2em]" style="color: var(--mag-accent);">
                                    Keunggulan Layanan Kami
                                </div>
                                <ul class="space-y-1.5" style="color: var(--mag-ink);">
                                    <li><strong>&bull; Binaan Al-Barkat:</strong> Fokus melayani mitra reseller &amp; proyek masjid.</li>
                                    <li><strong>&bull; Hanya 1 Showroom Pusat:</strong> Jl. K.H. Mas Mansyur No.24, Tanah Abang.</li>
                                    <li><strong>&bull; Jam Buka:</strong> {{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB' }} Setiap Hari.</li>
                                    <li><strong>&bull; Gratis Layanan:</strong> Obras, setting ruangan &amp; Free Ongkir se-Indonesia.</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Right Column: Daftar Isi & Editorial Showroom Photo -->
                        <div class="col-span-7 flex flex-col justify-between space-y-5">
                            <div class="space-y-3">
                                <div class="text-[8.5pt] font-extrabold uppercase tracking-[0.24em]" style="color: var(--mag-gold);">
                                    Indeks Edisi
                                </div>
                                <h2 class="mag-serif text-[24pt] font-semibold leading-none">
                                    Daftar Isi
                                </h2>

                                <div class="pt-2 space-y-3.5">
                                    @forelse($tocEntries as $entry)
                                        <div class="space-y-0.5">
                                            <div class="flex items-baseline">
                                                <span class="mag-serif text-[13pt] font-semibold mr-2.5" style="color: var(--mag-gold);">{{ $entry['chapter'] }}</span>
                                                <span class="text-[11pt] font-extrabold" style="color: var(--mag-ink);">{{ $entry['name'] }}</span>
                                                <span class="mag-dotted-leader"></span>
                                                <span class="text-[8.5pt] font-semibold mr-2" style="color: var(--mag-muted);">{{ $entry['count'] }} produk</span>
                                                <span class="mag-serif text-[12pt] font-bold" style="color: var(--mag-accent);">Hal. {{ str_pad((string) $entry['page'], 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            @if(!empty($entry['description']))
                                                <p class="pl-8 text-[8pt] leading-snug line-clamp-1" style="color: var(--mag-muted);">{{ $entry['description'] }}</p>
                                            @endif
                                        </div>
                                    @empty
                                        <p class="text-[9.5pt]" style="color: var(--mag-muted);">Belum ada kategori produk terpilih.</p>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Showroom Vignette -->
                            <div class="relative h-[68mm] overflow-hidden rounded-2xl border" style="border-color: var(--mag-line);">
                                <img src="{{ asset('images/ig/DRgl__akpe0_1.jpg') }}" alt="Showroom Marhaba Karpet Tanah Abang" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/35 to-transparent p-3.5 text-white flex items-end justify-between">
                                    <div>
                                        <div class="text-[7.5pt] font-bold uppercase tracking-[0.2em] text-[#F6D37A]">Showroom Pusat Tanah Abang</div>
                                        <div class="mag-serif text-[11pt] font-semibold">Stok Roll &amp; Permadani Siap Kirim Seluruh Indonesia</div>
                                    </div>
                                    <span class="text-[8pt] font-bold text-white/90">{{ $totalProducts }} Koleksi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Running Footer -->
                    <div class="flex items-center justify-between border-t pt-2.5 text-[8pt]" style="border-color: var(--mag-line); color: var(--mag-muted);">
                        <span>{{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }} &bull; WhatsApp {{ $waDisplay }} &bull; IG {{ $settings['instagram_handle'] ?? '@tanahabangkarpets' }}</span>
                        <span class="font-extrabold" style="color: var(--mag-ink);">Hal. {{ str_pad((string) $page['page_number'], 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </article>

            @elseif($page['type'] === 'category_page')
                <!-- ============================================================ -->
                <!-- PAGE: HALAMAN KOLEKSI PRODUK (EDITORIAL / GRID / SHOWCASE)   -->
                <!-- ============================================================ -->
                @php
                    /** @var \App\Models\Category $cat */
                    $cat = $page['category'];
                    $items = $page['items'];
                    $isOpener = (bool) $page['is_opener'];
                    $layout = $config['layout'];
                    $priceMode = $config['price_mode'];
                @endphp
                <article class="mag-page flex flex-col justify-between p-[13mm]">
                    <!-- Top Area: Running Header + Optional Category Opener -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between border-b pb-2 text-[8pt] uppercase tracking-[0.2em]" style="border-color: var(--mag-line); color: var(--mag-muted);">
                            <span class="font-bold" style="color: var(--mag-accent);">BAB {{ $page['chapter'] }} &bull; {{ strtoupper($cat->name) }}</span>
                            <span>{{ $settings['store_name'] ?? 'Marhaba Karpet' }} &bull; {{ $config['edition'] }}</span>
                        </div>

                        @if($isOpener)
                            <div class="flex items-end justify-between gap-4 pb-1">
                                <div class="space-y-1 max-w-[140mm]">
                                    <div class="text-[8pt] font-extrabold uppercase tracking-[0.24em]" style="color: var(--mag-gold);">
                                        Koleksi Bab {{ $page['chapter'] }}
                                    </div>
                                    <h2 class="mag-serif text-[23pt] font-semibold leading-none">{{ $cat->name }}</h2>
                                    @if($cat->description)
                                        <p class="text-[9pt] leading-snug line-clamp-2" style="color: var(--mag-muted);">{{ $cat->description }}</p>
                                    @endif
                                </div>
                                <div class="h-[2px] w-24 shrink-0 mag-gold-rule mb-2"></div>
                            </div>
                        @endif
                    </div>

                    <!-- Middle Area: Product Cards by Layout -->
                    <div class="flex-1 py-3 flex flex-col justify-center">
                        @if($layout === 'editorial' && $isOpener)
                            @php
                                $spotlight = $items->get(0);
                                $companions = $items->slice(1)->values();
                            @endphp
                            <div class="h-full flex flex-col gap-3.5">
                                @if($spotlight)
                                    <!-- Spotlight Horizontal Feature Card -->
                                    <div class="grid grid-cols-12 overflow-hidden rounded-2xl border shadow-xs {{ $companions->isEmpty() ? 'h-[165mm]' : 'h-[104mm]' }}"
                                         style="border-color: var(--mag-line); background: var(--mag-card-bg);">
                                        <div class="col-span-6 relative overflow-hidden bg-slate-100">
                                            <img src="{{ asset($spotlight->image_path) }}" alt="{{ $spotlight->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                            @if($spotlight->badge)
                                                <span class="absolute top-3 left-3 rounded-full px-2.5 py-0.5 text-[7.5pt] font-bold uppercase tracking-wider text-white" style="background: var(--mag-cover-bg);">
                                                    {{ $spotlight->badge }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-span-6 p-5 flex flex-col justify-between">
                                            <div class="space-y-2">
                                                <div class="flex items-center justify-between gap-2 text-[7.5pt] font-bold uppercase tracking-wider">
                                                    <span style="color: var(--mag-accent);">{{ $spotlight->sku }}</span>
                                                    <span class="{{ $spotlight->stock_status === 'Tersedia' ? 'text-emerald-700' : ($spotlight->stock_status === 'Pre-Order' ? 'text-amber-700' : 'text-red-600') }}">
                                                        &bull; {{ $spotlight->stock_status }}
                                                    </span>
                                                </div>
                                                <h3 class="mag-serif text-[16pt] font-semibold leading-tight line-clamp-2">{{ $spotlight->name }}</h3>
                                                <div class="h-[1.5px] w-12 mag-gold-rule"></div>
                                                <p class="text-[8.5pt] leading-relaxed line-clamp-3" style="color: var(--mag-muted);">{{ $spotlight->description }}</p>

                                                <div class="grid grid-cols-2 gap-x-3 gap-y-1 pt-1 text-[8pt] border-t" style="border-color: var(--mag-line);">
                                                    <div><span style="color: var(--mag-muted);">Ketebalan:</span> <strong>{{ $spotlight->thickness }}</strong></div>
                                                    <div><span style="color: var(--mag-muted);">Satuan:</span> <strong>/ {{ $spotlight->unitLabel() }}</strong></div>
                                                    <div class="col-span-2 truncate"><span style="color: var(--mag-muted);">Bahan:</span> <strong>{{ $spotlight->material }}</strong></div>
                                                    <div class="col-span-2 truncate"><span style="color: var(--mag-muted);">Asal:</span> <strong>{{ $spotlight->origin }}</strong></div>
                                                </div>
                                            </div>

                                            @include('catalogue.partials.price-badge', ['product' => $spotlight, 'priceMode' => $priceMode, 'waNumber' => $waNumber])
                                        </div>
                                    </div>
                                @endif

                                @if($companions->isNotEmpty())
                                    <div class="grid grid-cols-2 gap-3.5 flex-1">
                                        @foreach($companions as $prod)
                                            <div class="flex flex-col overflow-hidden rounded-2xl border shadow-xs h-[116mm]"
                                                 style="border-color: var(--mag-line); background: var(--mag-card-bg);">
                                                <div class="relative h-[58mm] overflow-hidden bg-slate-100 shrink-0">
                                                    <img src="{{ asset($prod->image_path) }}" alt="{{ $prod->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                                    @if($prod->badge)
                                                        <span class="absolute top-2.5 left-2.5 rounded-full px-2 py-0.5 text-[7pt] font-bold text-white" style="background: rgba(5,10,36,0.82);">
                                                            {{ $prod->badge }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="flex-1 p-3.5 flex flex-col justify-between">
                                                    <div class="space-y-1">
                                                        <div class="flex items-center justify-between text-[7.5pt] font-bold">
                                                            <span style="color: var(--mag-accent);">{{ $prod->sku }}</span>
                                                            <span class="{{ $prod->stock_status === 'Tersedia' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $prod->stock_status }}</span>
                                                        </div>
                                                        <h3 class="mag-serif text-[12pt] font-semibold leading-snug line-clamp-2">{{ $prod->name }}</h3>
                                                        <p class="text-[8pt] line-clamp-1" style="color: var(--mag-muted);">{{ $prod->thickness }} &bull; {{ $prod->material }}</p>
                                                        <p class="text-[8pt] leading-snug line-clamp-2" style="color: var(--mag-muted);">{{ $prod->description }}</p>
                                                    </div>
                                                    @include('catalogue.partials.price-badge', ['product' => $prod, 'priceMode' => $priceMode, 'waNumber' => $waNumber])
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                        @elseif($layout === 'showcase')
                            <!-- Showcase Layout: 2 Large Alternating Spreads per Page -->
                            <div class="h-full flex flex-col gap-4 justify-start">
                                @foreach($items as $idx => $prod)
                                    <div class="grid grid-cols-12 overflow-hidden rounded-2xl border shadow-xs {{ $isOpener ? 'h-[108mm]' : 'h-[120mm]' }}"
                                         style="border-color: var(--mag-line); background: var(--mag-card-bg);">
                                        <div class="col-span-6 relative overflow-hidden bg-slate-100 {{ $idx % 2 === 1 ? 'order-2' : '' }}">
                                            <img src="{{ asset($prod->image_path) }}" alt="{{ $prod->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                            @if($prod->badge)
                                                <span class="absolute top-3 left-3 rounded-full px-2.5 py-0.5 text-[7.5pt] font-bold text-white" style="background: rgba(5,10,36,0.82);">
                                                    {{ $prod->badge }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="col-span-6 p-5 flex flex-col justify-between {{ $idx % 2 === 1 ? 'order-1' : '' }}">
                                            <div class="space-y-2">
                                                <div class="flex items-center justify-between text-[7.5pt] font-bold uppercase tracking-wider">
                                                    <span style="color: var(--mag-accent);">{{ $prod->sku }}</span>
                                                    <span class="{{ $prod->stock_status === 'Tersedia' ? 'text-emerald-700' : 'text-amber-700' }}">&bull; {{ $prod->stock_status }}</span>
                                                </div>
                                                <h3 class="mag-serif text-[16pt] font-semibold leading-tight line-clamp-2">{{ $prod->name }}</h3>
                                                <div class="h-[1.5px] w-12 mag-gold-rule"></div>
                                                <p class="text-[8.5pt] leading-relaxed line-clamp-3" style="color: var(--mag-muted);">{{ $prod->description }}</p>
                                                <div class="grid grid-cols-2 gap-x-3 gap-y-1 pt-1.5 text-[8pt] border-t" style="border-color: var(--mag-line);">
                                                    <div><span style="color: var(--mag-muted);">Tebal:</span> <strong>{{ $prod->thickness }}</strong></div>
                                                    <div><span style="color: var(--mag-muted);">Satuan:</span> <strong>/ {{ $prod->unitLabel() }}</strong></div>
                                                    <div class="col-span-2 truncate"><span style="color: var(--mag-muted);">Bahan:</span> <strong>{{ $prod->material }}</strong></div>
                                                    <div class="col-span-2 truncate"><span style="color: var(--mag-muted);">Asal:</span> <strong>{{ $prod->origin }}</strong></div>
                                                </div>
                                            </div>
                                            @include('catalogue.partials.price-badge', ['product' => $prod, 'priceMode' => $priceMode, 'waNumber' => $waNumber])
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        @else
                            <!-- 2x2 Gallery Grid (4 items per page) -->
                            <div class="grid grid-cols-2 gap-3.5 h-full content-start">
                                @foreach($items as $prod)
                                    <div class="flex flex-col overflow-hidden rounded-2xl border shadow-xs {{ $isOpener ? 'h-[112mm]' : 'h-[124mm]' }}"
                                         style="border-color: var(--mag-line); background: var(--mag-card-bg);">
                                        <div class="relative {{ $isOpener ? 'h-[56mm]' : 'h-[66mm]' }} overflow-hidden bg-slate-100 shrink-0">
                                            <img src="{{ asset($prod->image_path) }}" alt="{{ $prod->name }}" loading="eager" decoding="sync" class="h-full w-full object-cover" />
                                            @if($prod->badge)
                                                <span class="absolute top-2.5 left-2.5 rounded-full px-2 py-0.5 text-[7pt] font-bold text-white" style="background: rgba(5,10,36,0.82);">
                                                    {{ $prod->badge }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex-1 p-3.5 flex flex-col justify-between">
                                            <div class="space-y-1">
                                                <div class="flex items-center justify-between text-[7.5pt] font-bold">
                                                    <span style="color: var(--mag-accent);">{{ $prod->sku }}</span>
                                                    <span class="{{ $prod->stock_status === 'Tersedia' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $prod->stock_status }}</span>
                                                </div>
                                                <h3 class="mag-serif text-[12pt] font-semibold leading-snug line-clamp-2">{{ $prod->name }}</h3>
                                                <p class="text-[8pt] line-clamp-1" style="color: var(--mag-muted);">{{ $prod->thickness }} &bull; {{ $prod->material }}</p>
                                                <p class="text-[8pt] leading-snug line-clamp-2" style="color: var(--mag-muted);">{{ $prod->description }}</p>
                                            </div>
                                            @include('catalogue.partials.price-badge', ['product' => $prod, 'priceMode' => $priceMode, 'waNumber' => $waNumber])
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Running Footer -->
                    <div class="flex items-center justify-between border-t pt-2 text-[8pt]" style="border-color: var(--mag-line); color: var(--mag-muted);">
                        <span>{{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }} &bull; WA {{ $waDisplay }} &bull; Free Ongkir Seluruh Indonesia</span>
                        <span class="font-extrabold" style="color: var(--mag-ink);">Hal. {{ str_pad((string) $page['page_number'], 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </article>

            @elseif($page['type'] === 'empty')
                <!-- ============================================================ -->
                <!-- PAGE: EMPTY FALLBACK                                         -->
                <!-- ============================================================ -->
                <article class="mag-page flex flex-col items-center justify-center p-[18mm] text-center space-y-4">
                    <h2 class="mag-serif text-[24pt] font-semibold">Belum Ada Produk Terpilih</h2>
                    <p class="text-[10pt] max-w-md" style="color: var(--mag-muted);">
                        Silakan kembali ke Generator Katalog Majalah dan pilih minimal satu produk atau kategori untuk diterbitkan.
                    </p>
                </article>

            @elseif($page['type'] === 'back_cover')
                <!-- ============================================================ -->
                <!-- PAGE: SAMPUL PENUTUP & PEMESANAN (FULL-BLEED A4)             -->
                <!-- ============================================================ -->
                <article class="mag-page mag-cover-surface flex flex-col justify-between p-[16mm]">
                    <div class="pointer-events-none absolute inset-[8mm] border" style="border-color: var(--mag-cover-border);"></div>

                    <div class="relative z-10 flex items-center justify-between border-b pb-4" style="border-color: var(--mag-cover-border);">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" loading="eager" decoding="sync" class="h-11 w-11 rounded-xl object-cover" />
                            <div>
                                <div class="text-[11px] font-extrabold uppercase tracking-[0.24em]" style="color: var(--mag-gold-soft);">
                                    {{ strtoupper($settings['store_name'] ?? 'MARHABA KARPET') }}
                                </div>
                                <div class="text-[10px] tracking-[0.16em] uppercase" style="color: var(--mag-cover-muted);">
                                    Reseller &amp; Distributor Karpet Impor
                                </div>
                            </div>
                        </div>
                        <div class="text-right text-[9pt] font-bold" style="color: var(--mag-gold-soft);">
                            {{ $config['edition'] }}
                        </div>
                    </div>

                    <div class="relative z-10 my-auto space-y-6">
                        <div class="space-y-3 max-w-[155mm]">
                            <div class="text-[9pt] font-bold uppercase tracking-[0.28em]" style="color: var(--mag-gold-soft);">
                                Konsultasi, Pemesanan &amp; Kemitraan Reseller
                            </div>
                            <h2 class="mag-serif text-[30pt] font-semibold leading-[1.1]">
                                Siap Membantu Kebutuhan Karpet Masjid, Kantor &amp; Reseller Anda.
                            </h2>
                            <div class="h-[2px] w-24 mag-gold-rule"></div>
                            <p class="text-[10pt] leading-relaxed" style="color: var(--mag-cover-muted);">
                                {{ $settings['store_profile'] ?? 'Kami binaan Al-Barkat dan khusus untuk yang mau jual lagi (reseller) serta produk berkualitas karpet masjid, kantor, dan permadani.' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-2xl border p-5 space-y-2" style="border-color: var(--mag-cover-border); background: var(--mag-cover-panel);">
                                <div class="text-[8.5pt] font-extrabold uppercase tracking-[0.2em]" style="color: var(--mag-gold-soft);">
                                    Showroom Pusat (Satu-Satunya)
                                </div>
                                <div class="text-[10pt] font-bold">{{ $settings['branch_policy'] ?? 'Hanya 1 Showroom Pusat (Tidak Buka Cabang Lain)' }}</div>
                                <p class="text-[9pt] leading-relaxed" style="color: var(--mag-cover-muted);">
                                    {{ $settings['address'] ?? 'Jl. K.H. Mas Mansyur No.24, Tanah Abang, Jakarta Pusat 10240' }}
                                </p>
                                <div class="text-[9pt] pt-1">
                                    <strong>Jam Buka:</strong> {{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB' }} (Setiap Hari)
                                </div>
                            </div>

                            <div class="rounded-2xl border p-5 space-y-2" style="border-color: var(--mag-cover-border); background: var(--mag-cover-panel);">
                                <div class="text-[8.5pt] font-extrabold uppercase tracking-[0.2em]" style="color: var(--mag-gold-soft);">
                                    Kontak Resmi &amp; Pemesanan
                                </div>
                                <div class="mag-serif text-[18pt] font-bold">{{ $waDisplay }}</div>
                                <div class="text-[9pt]" style="color: var(--mag-cover-muted);">
                                    <div>Website: <strong style="color: var(--mag-cover-text);">{{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }}</strong> / {{ $settings['domain_secondary'] ?? 'karpetmarhaba.id' }}</div>
                                    <div>Instagram: <strong style="color: var(--mag-cover-text);">{{ $settings['instagram_handle'] ?? '@tanahabangkarpets' }}</strong></div>
                                </div>
                                <div class="pt-1.5">
                                    <span class="inline-block rounded-full bg-[#168A45] px-3 py-1 text-[8.5pt] font-extrabold text-white">
                                        FREE ONGKIR SELURUH INDONESIA
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 flex items-center justify-between border-t pt-4 text-[8.5pt]" style="border-color: var(--mag-cover-border); color: var(--mag-cover-muted);">
                        <span>&copy; {{ date('Y') }} {{ $settings['store_name'] ?? 'Marhaba Karpet' }} &bull; Binaan Al-Barkat</span>
                        <span class="font-bold" style="color: var(--mag-gold-soft);">Hal. {{ str_pad((string) $page['page_number'], 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </article>
            @endif
        @endforeach
    </main>

    <script>
        (function () {
            const stack = document.getElementById('mag-pages-stack');
            const printBtn = document.getElementById('mag-print-btn');
            const copyUrlBtn = document.getElementById('mag-copy-url-btn');
            const autoprint = @json((bool) $config['autoprint']);

            function fitPagesToViewport() {
                if (!stack) return;
                const pages = stack.querySelectorAll('.mag-page');
                const available = Math.max(280, window.innerWidth - 32);
                const a4Px = 794; // 210mm at 96dpi
                const scale = available < a4Px ? Math.min(1, available / a4Px) : 1;
                pages.forEach((p) => {
                    p.style.zoom = scale < 1 ? String(scale) : '';
                });
            }

            async function waitForImagesAndPrint() {
                const imgs = Array.from(document.querySelectorAll('.mag-page img'));
                await Promise.all(
                    imgs.map((img) => {
                        if (img.complete) return Promise.resolve();
                        return new Promise((resolve) => {
                            img.addEventListener('load', resolve, { once: true });
                            img.addEventListener('error', resolve, { once: true });
                        });
                    })
                );
                window.print();
            }

            window.addEventListener('resize', fitPagesToViewport);
            fitPagesToViewport();

            printBtn?.addEventListener('click', waitForImagesAndPrint);

            copyUrlBtn?.addEventListener('click', async () => {
                const orig = copyUrlBtn.textContent;
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    copyUrlBtn.textContent = 'Link Tersalin!';
                    setTimeout(() => { copyUrlBtn.textContent = orig; }, 2200);
                } catch (err) {
                    window.prompt('Salin tautan katalog ini:', window.location.href);
                }
            });

            if (autoprint) {
                window.addEventListener('load', () => {
                    setTimeout(waitForImagesAndPrint, 250);
                });
            }
        })();
    </script>
</body>

</html>
