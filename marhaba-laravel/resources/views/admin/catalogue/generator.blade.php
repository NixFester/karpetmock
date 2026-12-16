@extends('layouts.admin')

@section('title', 'Generator Katalog Majalah — Admin Marhaba Karpet')
@section('page_title', 'Generator Katalog Majalah (Lookbook PDF)')

@section('content')
<div class="rounded-3xl border border-[#DCE3F2] bg-gradient-to-r from-[#050A24] via-[#0A1854] to-[#0D25C9] p-5 sm:p-6 text-white shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#C99A3B]/20 border border-[#C99A3B]/40 px-3 py-0.5 text-[11px] font-bold text-[#F6D37A]">
                Majalah Digital &amp; Cetak A4 • Bahasa Indonesia
            </span>
            <h2 class="font-editorial text-xl sm:text-2xl font-bold tracking-tight">Buat Katalog Karpet Bergaya Majalah Mewah</h2>
            <p class="text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                Susun katalog eksklusif berisi seluruh foto koleksi karpet dengan sampul editorial, daftar isi otomatis, spesifikasi lengkap, dan format cetak A4 siap simpan ke PDF atau dibagikan lewat WhatsApp.
            </p>
        </div>
        <div class="shrink-0 text-left md:text-right text-xs text-blue-100 space-y-0.5">
            <div class="text-2xl font-extrabold text-white">{{ $allProductsCount }}</div>
            <div>Foto Produk Siap Terbit</div>
        </div>
    </div>
</div>

<form id="catalogue-generator-form" action="{{ route('catalogue.magazine') }}" method="GET" target="_blank" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <input type="hidden" name="autoprint" id="cat-autoprint-input" value="0" />

    <!-- Left 2/3 Column: Editorial Settings + Product Picker -->
    <div class="lg:col-span-8 space-y-5">
        <!-- 1. Identitas & Sampul Majalah -->
        <section class="rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-[#06135E]">1. Identitas &amp; Sampul Majalah</h3>
                <p class="text-xs text-slate-500">Atur judul edisi dan nama penerima khusus jika katalog dikirim ke DKM Masjid, kantor, atau mitra reseller.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="cat-title" class="block text-xs font-bold text-slate-700 mb-1">Judul Sampul Majalah</label>
                    <input type="text" id="cat-title" name="title" value="Koleksi Karpet Eksklusif" maxlength="120"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold focus:border-[#0A24B8] focus:outline-none" />
                </div>
                <div class="sm:col-span-2">
                    <label for="cat-subtitle" class="block text-xs font-bold text-slate-700 mb-1">Subjudul Editorial</label>
                    <input type="text" id="cat-subtitle" name="subtitle" value="Kurasi Karpet Masjid, Kantor &amp; Permadani Impor Turki &amp; Persia" maxlength="220"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0A24B8] focus:outline-none" />
                </div>
                <div>
                    <label for="cat-edition" class="block text-xs font-bold text-slate-700 mb-1">Nama Edisi</label>
                    <input type="text" id="cat-edition" name="edition" value="{{ $defaultEdition }}" maxlength="60"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0A24B8] focus:outline-none" />
                </div>
                <div>
                    <label for="cat-recipient" class="block text-xs font-bold text-slate-700 mb-1">Disiapkan Khusus Untuk <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <input type="text" id="cat-recipient" name="recipient" value="" maxlength="120"
                           placeholder="Misal: DKM Masjid Al-Ikhlas / Mitra Reseller Bandung"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0A24B8] focus:outline-none" />
                </div>
                <div class="sm:col-span-2">
                    <label for="cat-intro" class="block text-xs font-bold text-slate-700 mb-1">Catatan Kurator / Surat Pengantar <span class="font-normal text-slate-400">(Opsional)</span></label>
                    <textarea id="cat-intro" name="intro_note" rows="2" maxlength="600"
                              placeholder="Kosongkan untuk memakai teks pengantar editorial mewah bawaan Marhaba Karpet..."
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-[#0A24B8] focus:outline-none"></textarea>
                </div>
            </div>
        </section>

        <!-- 2. Gaya Desain & Tata Letak -->
        <section class="rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-[#06135E]">2. Gaya Desain, Tata Letak &amp; Mode Harga</h3>
                <p class="text-xs text-slate-500">Pilih nuansa warna majalah, susunan halaman A4, serta apakah harga ditampilkan atau diarahkan ke WhatsApp.</p>
            </div>

            <!-- Theme Selector -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Tema Visual Majalah</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="group relative flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <input type="radio" name="theme" value="obsidian" checked class="mt-1 accent-[#0A24B8]" data-summary-trigger />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="h-3.5 w-3.5 rounded-full bg-[#050A24] ring-1 ring-slate-300"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#C99A3B]"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#FAF8F4] ring-1 ring-slate-300"></span>
                            </div>
                            <div class="mt-1.5 text-xs font-extrabold text-slate-900">Atelier Obsidian &amp; Emas</div>
                            <div class="text-[11px] text-slate-500">Sampul biru-malam gelap dengan aksen emas elegan.</div>
                        </div>
                    </label>

                    <label class="group relative flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <input type="radio" name="theme" value="ivory" class="mt-1 accent-[#0A24B8]" data-summary-trigger />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="h-3.5 w-3.5 rounded-full bg-[#F8F5EE] ring-1 ring-slate-300"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#B68932]"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#1E293B]"></span>
                            </div>
                            <div class="mt-1.5 text-xs font-extrabold text-slate-900">Ivory Minimalis</div>
                            <div class="text-[11px] text-slate-500">Krem hangat terang bergaya majalah arsitektur modern.</div>
                        </div>
                    </label>

                    <label class="group relative flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <input type="radio" name="theme" value="emerald" class="mt-1 accent-[#0A24B8]" data-summary-trigger />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="h-3.5 w-3.5 rounded-full bg-[#06281E]"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#D4AF5A]"></span>
                                <span class="h-3.5 w-3.5 rounded-full bg-[#FAF8F4] ring-1 ring-slate-300"></span>
                            </div>
                            <div class="mt-1.5 text-xs font-extrabold text-slate-900">Royal Zamrud &amp; Emas</div>
                            <div class="text-[11px] text-slate-500">Hijau zamrud islami mewah, cocok untuk proposal masjid.</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Layout Selector -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">Tata Letak Halaman Produk</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <label class="cursor-pointer rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="layout" value="showcase" checked class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="text-xs font-extrabold text-slate-900">Showcase Besar (2 / Hal)</span>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500">Foto motif lebih besar &amp; detail, 2 produk per halaman A4.</p>
                    </label>

                    <label class="cursor-pointer rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="layout" value="editorial" class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="text-xs font-extrabold text-slate-900">Editorial Majalah</span>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500">1 produk unggulan besar + 2 pendamping di pembuka bab, lalu grid 2×2.</p>
                    </label>

                    <label class="cursor-pointer rounded-2xl border border-slate-200 p-3.5 hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:bg-[#F5F7FF]">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="layout" value="grid" class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="text-xs font-extrabold text-slate-900">Galeri 4 Produk / Hal</span>
                        </div>
                        <p class="mt-1 text-[11px] text-slate-500">Katalog rapi 4 kartu per halaman A4 untuk banyak foto sekaligus.</p>
                    </label>
                </div>
            </div>

            <!-- Price Mode & Page Sections -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                <div>
                    <label for="cat-price-mode" class="block text-xs font-bold text-slate-700 mb-1">Tampilan Harga di Katalog</label>
                    <select id="cat-price-mode" name="price_mode" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold focus:border-[#0A24B8] focus:outline-none" data-summary-trigger>
                        <option value="none" selected>Tanpa Harga (Tanya Harga via WA / Hubungi Admin)</option>
                        <option value="retail">Tampilkan Harga Ecer / Proyek</option>
                        <option value="reseller">Tampilkan Harga Reseller / Grosir</option>
                        <option value="both">Tampilkan Harga Ecer &amp; Reseller</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700">Kelengkapan Halaman &amp; Filter</label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <label class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer">
                            <input type="hidden" name="show_cover" value="0" />
                            <input type="checkbox" name="show_cover" value="1" checked class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="font-semibold text-slate-700">Sampul Depan</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer">
                            <input type="hidden" name="show_toc" value="0" />
                            <input type="checkbox" name="show_toc" value="1" checked class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="font-semibold text-slate-700">Daftar Isi</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer">
                            <input type="hidden" name="show_back_cover" value="0" />
                            <input type="checkbox" name="show_back_cover" value="1" checked class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="font-semibold text-slate-700">Sampul Penutup</span>
                        </label>
                        <label class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 cursor-pointer">
                            <input type="checkbox" name="in_stock_only" value="1" class="accent-[#0A24B8]" data-summary-trigger />
                            <span class="font-semibold text-slate-700">Stok Tersedia Saja</span>
                        </label>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Pilih Koleksi & Foto Produk -->
        <section class="rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm font-extrabold text-[#06135E]">3. Pilih Koleksi &amp; Foto Produk</h3>
                    <p class="text-xs text-slate-500">Semua produk terpilih otomatis masuk beserta foto showroom masing-masing.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="cat-select-all-btn" class="rounded-full border border-[#0A24B8] bg-[#EEF2FF] px-3 py-1.5 text-xs font-bold text-[#0A24B8] hover:bg-[#DBE4FF] cursor-pointer">
                        Pilih Semua
                    </button>
                    <button type="button" id="cat-clear-all-btn" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                        Kosongkan
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                @foreach($categories as $category)
                    @if($category->products->isNotEmpty())
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-3.5 space-y-3" data-cat-group="{{ $category->id }}">
                            <div class="flex items-center justify-between gap-2">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" checked data-cat-toggle="{{ $category->id }}" class="h-4 w-4 accent-[#0A24B8]" />
                                    <span class="text-xs font-extrabold text-[#06135E] uppercase tracking-wide">{{ $category->name }}</span>
                                    <span class="rounded-full bg-white border border-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-600">{{ $category->products->count() }} produk</span>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($category->products as $product)
                                    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-2.5 cursor-pointer hover:border-[#0A24B8] has-[:checked]:border-[#0A24B8] has-[:checked]:ring-1 has-[:checked]:ring-[#0A24B8]/20">
                                        <input type="checkbox"
                                               name="products[]"
                                               value="{{ $product->id }}"
                                               checked
                                               data-product-checkbox
                                               data-cat-id="{{ $category->id }}"
                                               data-stock-status="{{ $product->stock_status }}"
                                               class="h-4 w-4 shrink-0 accent-[#0A24B8]" />
                                        <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-12 w-12 shrink-0 rounded-lg object-cover border border-slate-100" />
                                        <div class="min-w-0 flex-1">
                                            <div class="text-xs font-bold text-slate-900 line-clamp-1">{{ $product->name }}</div>
                                            <div class="mt-0.5 flex items-center gap-2 text-[10px] text-slate-500">
                                                <span>{{ $product->sku }}</span>
                                                <span>•</span>
                                                <span class="{{ $product->stock_status === 'Tersedia' ? 'text-emerald-700 font-semibold' : ($product->stock_status === 'Pre-Order' ? 'text-amber-700 font-semibold' : 'text-red-600 font-semibold') }}">{{ $product->stock_status }}</span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    </div>

    <!-- Right 1/3 Sticky Column: Live Summary & Publish Actions -->
    <aside class="lg:col-span-4 lg:sticky lg:top-6 space-y-4">
        <div class="rounded-3xl border border-[#DCE3F2] bg-white p-5 shadow-xs space-y-4">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-[#0A24B8]">Ringkasan Terbitan</span>
                <h3 class="mt-0.5 text-base font-extrabold text-[#06135E]">Pratinjau Katalog A4</h3>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-[#F8FAFF] p-4 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Tema Desain</span>
                    <strong id="summary-theme-label" class="text-[#06135E]">Atelier Obsidian &amp; Emas</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tata Letak</span>
                    <strong id="summary-layout-label" class="text-slate-800">Showcase Besar (2 / Hal)</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Mode Harga</span>
                    <strong id="summary-price-label" class="text-slate-800">Tanpa Harga (WA)</strong>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2">
                    <span class="text-slate-500">Produk Terpilih</span>
                    <strong id="summary-product-count" class="text-[#0A24B8]">{{ $allProductsCount }} foto produk</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Perkiraan Halaman</span>
                    <strong id="summary-page-estimate" class="text-slate-900">~6 halaman A4</strong>
                </div>
            </div>

            <div class="space-y-2.5">
                <button type="submit" id="cat-open-btn"
                        class="w-full rounded-full bg-[#0A24B8] py-3 px-5 text-sm font-extrabold text-white shadow-sm hover:bg-[#081C91] transition cursor-pointer">
                    Buka Katalog Majalah
                </button>
                <button type="button" id="cat-print-btn"
                        class="w-full rounded-full border border-[#06135E] bg-white py-2.5 px-5 text-xs font-extrabold text-[#06135E] hover:bg-[#F0F4FF] transition cursor-pointer">
                    Buka &amp; Langsung Cetak PDF
                </button>
                <button type="button" id="cat-copy-link-btn"
                        class="w-full rounded-full border border-emerald-300 bg-emerald-50 py-2.5 px-5 text-xs font-bold text-emerald-800 hover:bg-emerald-100 transition cursor-pointer">
                    Salin Link Katalog (Untuk WhatsApp)
                </button>
                <p id="cat-copy-feedback" class="hidden text-center text-[11px] font-bold text-emerald-700">
                    Link katalog majalah berhasil disalin!
                </p>
            </div>

            <p class="text-[11px] text-slate-500 leading-relaxed border-t border-slate-100 pt-3">
                <strong>Tips Cetak PDF:</strong> Saat dialog cetak terbuka, pilih <em>Simpan sebagai PDF</em>, ukuran kertas <strong>A4</strong>, margin <strong>Tidak Ada / None</strong>, dan aktifkan <strong>Grafis Latar Belakang (Background Graphics)</strong>.
            </p>
        </div>
    </aside>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('catalogue-generator-form');
    if (!form) return;

    const autoprintInput = document.getElementById('cat-autoprint-input');
    const productCheckboxes = Array.from(form.querySelectorAll('[data-product-checkbox]'));
    const catToggles = Array.from(form.querySelectorAll('[data-cat-toggle]'));
    const selectAllBtn = document.getElementById('cat-select-all-btn');
    const clearAllBtn = document.getElementById('cat-clear-all-btn');
    const printBtn = document.getElementById('cat-print-btn');
    const copyBtn = document.getElementById('cat-copy-link-btn');
    const copyFeedback = document.getElementById('cat-copy-feedback');

    const THEME_NAMES = {
        obsidian: 'Atelier Obsidian & Emas',
        ivory: 'Ivory Minimalis',
        emerald: 'Royal Zamrud & Emas',
    };
    const LAYOUT_NAMES = {
        editorial: 'Editorial Majalah',
        grid: 'Galeri 4 Produk / Hal',
        showcase: 'Showcase Besar (2 / Hal)',
    };
    const PRICE_NAMES = {
        none: 'Tanpa Harga (WA)',
        retail: 'Harga Ecer / Proyek',
        reseller: 'Harga Reseller / Grosir',
        both: 'Harga Ecer & Reseller',
    };

    function updateSummary() {
        const theme = form.querySelector('input[name="theme"]:checked')?.value || 'obsidian';
        const layout = form.querySelector('input[name="layout"]:checked')?.value || 'showcase';
        const priceMode = form.querySelector('select[name="price_mode"]')?.value || 'none';
        const inStockOnly = Boolean(form.querySelector('input[name="in_stock_only"]')?.checked);
        const showCover = Boolean(form.querySelector('input[type="checkbox"][name="show_cover"]')?.checked);
        const showToc = Boolean(form.querySelector('input[type="checkbox"][name="show_toc"]')?.checked);
        const showBack = Boolean(form.querySelector('input[type="checkbox"][name="show_back_cover"]')?.checked);

        const activeByCat = {};
        let selectedCount = 0;

        productCheckboxes.forEach((cb) => {
            if (!cb.checked) return;
            if (inStockOnly && cb.getAttribute('data-stock-status') === 'Habis') return;
            selectedCount++;
            const catId = cb.getAttribute('data-cat-id');
            activeByCat[catId] = (activeByCat[catId] || 0) + 1;
        });

        let pages = (showCover ? 1 : 0) + (showToc ? 1 : 0) + (showBack ? 1 : 0);
        const catCounts = Object.values(activeByCat);
        if (catCounts.length === 0) {
            pages += 1;
        } else {
            catCounts.forEach((n) => {
                if (layout === 'grid') pages += Math.ceil(n / 4);
                else if (layout === 'showcase') pages += Math.ceil(n / 2);
                else pages += n <= 3 ? 1 : 1 + Math.ceil((n - 3) / 4);
            });
        }

        document.getElementById('summary-theme-label').textContent = THEME_NAMES[theme] || theme;
        document.getElementById('summary-layout-label').textContent = LAYOUT_NAMES[layout] || layout;
        document.getElementById('summary-price-label').textContent = PRICE_NAMES[priceMode] || priceMode;
        document.getElementById('summary-product-count').textContent = `${selectedCount} foto produk`;
        document.getElementById('summary-page-estimate').textContent = `${pages} halaman A4`;

        catToggles.forEach((toggle) => {
            const catId = toggle.getAttribute('data-cat-toggle');
            const groupCbs = productCheckboxes.filter((cb) => cb.getAttribute('data-cat-id') === catId);
            const checkedInGroup = groupCbs.filter((cb) => cb.checked).length;
            toggle.checked = checkedInGroup === groupCbs.length && groupCbs.length > 0;
            toggle.indeterminate = checkedInGroup > 0 && checkedInGroup < groupCbs.length;
        });
    }

    catToggles.forEach((toggle) => {
        toggle.addEventListener('change', () => {
            const catId = toggle.getAttribute('data-cat-toggle');
            productCheckboxes
                .filter((cb) => cb.getAttribute('data-cat-id') === catId)
                .forEach((cb) => {
                    cb.checked = toggle.checked;
                });
            updateSummary();
        });
    });

    selectAllBtn?.addEventListener('click', () => {
        productCheckboxes.forEach((cb) => { cb.checked = true; });
        updateSummary();
    });

    clearAllBtn?.addEventListener('click', () => {
        productCheckboxes.forEach((cb) => { cb.checked = false; });
        updateSummary();
    });

    form.addEventListener('change', updateSummary);

    form.addEventListener('submit', () => {
        setTimeout(() => {
            if (autoprintInput) autoprintInput.value = '0';
        }, 150);
    });

    printBtn?.addEventListener('click', () => {
        if (autoprintInput) autoprintInput.value = '1';
        form.submit();
    });

    copyBtn?.addEventListener('click', async () => {
        if (autoprintInput) autoprintInput.value = '0';
        const data = new FormData(form);
        const params = new URLSearchParams();
        const checkedProducts = productCheckboxes.filter((cb) => cb.checked);
        const allChecked = checkedProducts.length === productCheckboxes.length;

        for (const [key, val] of data.entries()) {
            const strVal = String(val).trim();
            if (key === 'autoprint' && strVal === '0') continue;
            if ((key === 'recipient' || key === 'intro_note') && strVal === '') continue;
            if (key === 'products[]' && allChecked) continue;
            params.append(key, strVal);
        }

        const url = `${form.action}?${params.toString()}`;
        try {
            await navigator.clipboard.writeText(url);
            copyFeedback?.classList.remove('hidden');
            setTimeout(() => copyFeedback?.classList.add('hidden'), 3000);
        } catch (err) {
            window.prompt('Salin tautan katalog majalah ini:', url);
        }
    });

    updateSummary();
});
</script>
@endsection
