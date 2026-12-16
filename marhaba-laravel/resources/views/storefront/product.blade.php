@extends('layouts.app')

@section('title', $product->name.' — '.($settings['store_name'] ?? 'Marhaba Karpet'))
@section('meta_description', $product->description)

@section('content')
@php
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '6281380794779');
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
        'products' => [
            [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'category_name' => $product->category?->name,
                'badge' => $product->badge,
                'image_path' => $product->image_path,
                'unit_type' => $product->unit_type,
                'unit_label' => $product->unitLabel(),
                'calc_mode' => $product->calcMode(),
                'unit_step_m' => $product->unitStepMeters(),
                'has_price' => $product->hasPrice(),
                'price_retail' => $product->price_retail,
                'price_reseller' => $product->price_reseller,
                'min_reseller_qty' => $product->min_reseller_qty,
                'wa_inquiry_url' => $product->buildWhatsappInquiryUrl($waNumber),
                'thickness' => $product->thickness,
                'material' => $product->material,
                'origin' => $product->origin,
                'stock_status' => $product->stock_status,
                'standard_sizes_json' => $product->standard_sizes_json,
                'advisor_tags_json' => $product->advisor_tags_json,
            ],
        ],
    ];
@endphp

<script id="marhaba-store-data" type="application/json">{!! json_encode($storePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

<div class="mx-auto max-w-6xl px-4 py-6 sm:py-10 space-y-8">
    <nav class="text-xs text-slate-500 flex items-center gap-2">
        <a href="{{ route('storefront.index') }}" class="hover:text-[#0A24B8] font-semibold">Beranda</a>
        <span>/</span>
        <span>{{ $product->category?->name }}</span>
        <span>/</span>
        <span class="text-slate-800 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 space-y-4">
            <div class="overflow-hidden rounded-3xl border border-[#DCE3F2] bg-white shadow-xs">
                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover" />
            </div>
            <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4 space-y-2 text-xs">
                <div class="font-extrabold text-[#06135E]">Spesifikasi Produk ({{ $product->sku }})</div>
                <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Kategori</span><strong>{{ $product->category?->name }}</strong></div>
                <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Ketebalan</span><strong>{{ $product->thickness }}</strong></div>
                <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Bahan</span><strong>{{ $product->material }}</strong></div>
                <div class="flex justify-between py-1 border-b border-slate-100"><span class="text-slate-500">Asal / Kualitas</span><strong>{{ $product->origin }}</strong></div>
                <div class="flex justify-between py-1"><span class="text-slate-500">Pengiriman</span><strong class="text-emerald-700">Free Ongkir Seluruh Indonesia</strong></div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-7 shadow-xs space-y-5">
            <div>
                <span class="inline-block rounded-full bg-[#050A24] px-3 py-1 text-[11px] font-bold text-white">{{ $product->badge ?? $product->category?->name }}</span>
                <h1 class="font-display mt-2 text-2xl sm:text-3xl font-extrabold text-[#050A24]">{{ $product->name }}</h1>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $product->description }}</p>

                @if($product->hasPrice())
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-[#DDE5FF] bg-[#F0F4FF] p-3.5">
                            <div class="text-[11px] font-bold text-[#0D25C9]">Harga Ecer / Satuan</div>
                            <div class="text-lg font-extrabold text-[#050A24]">{{ \App\Models\Product::formatRupiah($product->price_retail) }} <span class="text-xs font-medium">/ {{ $product->unitLabel() }}</span></div>
                        </div>
                        <div class="rounded-2xl border border-[#EBD6A7] bg-[#FDF8EC] p-3.5">
                            <div class="text-[11px] font-bold text-[#8B6214]">Harga Reseller (Min. {{ $product->min_reseller_qty }})</div>
                            <div class="text-lg font-extrabold text-[#6E4B0A]">{{ \App\Models\Product::formatRupiah($product->price_reseller) }} <span class="text-xs font-medium">/ {{ $product->unitLabel() }}</span></div>
                        </div>
                    </div>
                @else
                    <div class="mt-4 rounded-2xl border border-[#DDE5FF] bg-[#F0F4FF] p-4 space-y-1">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#0D25C9]">Info Harga Ecer &amp; Grosir Reseller</div>
                        <div class="text-lg font-extrabold text-[#050A24]">Hubungi Admin untuk Harga Terbaik</div>
                        <p class="text-xs text-slate-600">Konsultasikan kebutuhan ukuran, harga ecer maupun harga khusus reseller (jual lagi), serta promo Free Ongkir Seluruh Indonesia langsung via WhatsApp.</p>
                    </div>
                @endif
            </div>

            @if($product->hasPrice())
                <form id="calc-form" data-embedded-product-id="{{ $product->id }}" class="space-y-4 border-t border-slate-100 pt-4">
                <input type="hidden" id="calc-product-id" value="{{ $product->id }}" />
                <div id="calc-unit-price-readout" class="hidden"></div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">1. Pilih Tipe Harga</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-calc-buyer="retail" class="rounded-xl border border-slate-200 py-2.5 px-3 text-xs font-bold cursor-pointer">Pembeli Langsung (Ecer)</button>
                        <button type="button" data-calc-buyer="reseller" class="rounded-xl border border-slate-200 py-2.5 px-3 text-xs font-bold cursor-pointer">Reseller / Jual Lagi</button>
                    </div>
                </div>

                <div id="calc-size-mode-wrap">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">2. Mode Ukuran</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-calc-size-mode="standard" class="rounded-xl border border-slate-200 py-2 px-3 text-xs font-bold cursor-pointer">Ukuran Standar / Roll</button>
                        <button type="button" data-calc-size-mode="custom" class="rounded-xl border border-slate-200 py-2 px-3 text-xs font-bold cursor-pointer">Ukuran Custom (m²)</button>
                    </div>
                </div>

                <div id="calc-standard-wrap">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Ukuran</label>
                    <div id="calc-standard-pills" class="grid grid-cols-1 sm:grid-cols-2 gap-2"></div>
                </div>

                <div id="calc-custom-wrap" class="hidden rounded-2xl border border-[#DCE3F2] bg-[#F6F8FC] p-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="calc-custom-width" class="block text-[11px] font-semibold text-slate-600 mb-1">Lebar (m)</label>
                            <input type="number" id="calc-custom-width" min="0.05" max="50" step="0.05" value="2.0" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold" />
                        </div>
                        <div>
                            <label for="calc-custom-length" class="block text-[11px] font-semibold text-slate-600 mb-1">Panjang (m)</label>
                            <input type="number" id="calc-custom-length" min="0.05" max="200" step="0.05" value="3.0" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold" />
                        </div>
                    </div>
                    <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                        <span class="text-[11px] font-semibold text-slate-500 mr-0.5">Potong cepat panjang:</span>
                        <button type="button" data-custom-length-preset="0.25" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">25 cm</button>
                        <button type="button" data-custom-length-preset="0.5" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">50 cm (0,5 m)</button>
                        <button type="button" data-custom-length-preset="1" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">1 m</button>
                        <button type="button" data-custom-length-preset="1.5" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">1,5 m</button>
                        <button type="button" data-custom-length-preset="2" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">2 m</button>
                        <button type="button" data-custom-length-preset="3" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-bold text-slate-700 hover:border-[#0000FE] hover:text-[#0000FE] cursor-pointer">3 m</button>
                    </div>
                    <p id="calc-custom-area-readout" class="mt-2 text-xs font-bold text-[#0A24B8]">Luas terhitung: 6,00 m²</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">3. Layanan Marhaba Karpet</label>
                    <div class="space-y-1.5">
                        @foreach($addons as $addon)
                            <label class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs cursor-pointer">
                                <span class="flex items-center gap-2 font-medium text-slate-800">
                                    <input type="checkbox" data-calc-addon value="{{ $addon->id }}" @checked($addon->is_free_promo) class="h-4 w-4 accent-[#0A24B8]" />
                                    <span>{{ $addon->name }}</span>
                                </span>
                                <span class="font-bold {{ $addon->is_free_promo ? 'text-emerald-700' : 'text-slate-700' }}">{{ $addon->rate_label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label id="calc-qty-label" for="calc-qty" class="block text-xs font-bold text-slate-700 mb-1">Jumlah</label>
                        <div class="flex items-center overflow-hidden rounded-xl border border-slate-300">
                            <button type="button" id="calc-qty-minus" class="px-3 py-2 bg-slate-100 font-bold cursor-pointer">−</button>
                            <input type="number" id="calc-qty" min="1" max="500" value="1" class="w-full text-center py-2 text-sm font-bold" />
                            <button type="button" id="calc-qty-plus" class="px-3 py-2 bg-slate-100 font-bold cursor-pointer">+</button>
                        </div>
                    </div>
                    <div>
                        <label for="calc-buyer-name" class="block text-xs font-bold text-slate-700 mb-1">Nama / Toko</label>
                        <input type="text" id="calc-buyer-name" placeholder="Nama Anda / Reseller" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                    </div>
                    <div>
                        <label for="calc-buyer-city" class="block text-xs font-bold text-slate-700 mb-1">Kota Tujuan</label>
                        <input type="text" id="calc-buyer-city" placeholder="Free Ongkir Indonesia" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                    </div>
                </div>

                <div class="rounded-2xl border border-[#DCE3F2] bg-[#EEF2FF] p-3.5 space-y-1.5 text-xs">
                    <div class="flex justify-between"><span>Ukuran (<span id="calc-summary-dim"></span>)</span><strong id="calc-summary-base">Rp 0</strong></div>
                    <div class="flex justify-between"><span>Layanan Tambahan</span><strong id="calc-summary-addons">Rp 0</strong></div>
                    <div class="flex justify-between text-emerald-700 font-semibold"><span>Ongkos Kirim Seluruh Indonesia</span><strong>GRATIS (Rp 0)</strong></div>
                    <div class="flex justify-between border-t border-[#CBD5F5] pt-2 text-base font-extrabold text-[#06135E]">
                        <span>Total Harga Fix</span>
                        <span id="calc-summary-total">Rp 0</span>
                    </div>
                </div>

                <button type="submit" id="calc-submit-btn" class="w-full rounded-full bg-[#050A24] py-3.5 px-5 text-sm font-extrabold text-white hover:bg-[#0000FE] transition cursor-pointer">
                    Buat Nota Harga Fix & Pesan via WhatsApp
                </button>
            </form>
            @else
                <div class="border-t border-slate-100 pt-5 space-y-3">
                    @if($product->stock_status === 'Habis')
                        <button type="button" disabled class="w-full rounded-full bg-slate-300 py-3.5 px-5 text-sm font-extrabold text-white">
                            Stok Habis
                        </button>
                    @else
                        <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex w-full items-center justify-center rounded-full bg-[#168A45] py-3.5 px-5 text-sm font-extrabold text-white shadow-md hover:bg-[#116E36] transition">
                            Tanya Harga &amp; Pesan via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('storefront.index') }}#katalog"
                       class="flex w-full items-center justify-center rounded-full border border-slate-300 bg-white py-3 px-5 text-xs font-bold text-slate-700 hover:border-[#0A24B8] hover:text-[#0A24B8] transition">
                        &larr; Lihat Koleksi Karpet Lainnya
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <section class="pt-4">
            <h2 class="font-display text-xl font-extrabold text-[#050A24]">Produk Sejenis Lainnya</h2>
            <div class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-3.5">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('storefront.product', ['product' => $rel->slug]) }}" class="card-modern rounded-2xl p-2.5">
                        <img src="{{ asset($rel->image_path) }}" alt="{{ $rel->name }}" class="aspect-[4/5] w-full rounded-xl object-cover" loading="lazy" />
                        <div class="mt-2 text-xs font-bold text-slate-900 line-clamp-2">{{ $rel->name }}</div>
                        @if($rel->hasPrice())
                            <div class="mt-1 text-xs font-extrabold text-[#0D25C9]">{{ \App\Models\Product::formatRupiah($rel->price_retail) }} / {{ $rel->unitLabel() }}</div>
                        @else
                            <div class="mt-1 text-xs font-extrabold text-[#168A45]">Hubungi Admin</div>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

<!-- Preview Nota Modal -->
<div id="nota-preview-modal" class="no-print fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4" role="dialog" aria-modal="true">
    <div data-modal-panel class="w-full max-w-md rounded-3xl bg-white p-5 shadow-2xl border border-[#DCE3F2] space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.jpg') }}" alt="Marhaba Karpet" class="h-9 w-9 rounded-lg" />
                <div>
                    <div class="text-sm font-extrabold text-[#06135E]">Nota Berhasil Dibuat</div>
                    <div id="nota-modal-invoice" class="text-xs font-bold text-[#0A24B8]"></div>
                </div>
            </div>
            <button type="button" id="close-nota-preview-modal" class="h-8 w-8 rounded-full bg-slate-100 font-bold text-slate-700 cursor-pointer">×</button>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3.5 text-xs space-y-1.5">
            <div class="flex justify-between"><span class="text-slate-500">Tanggal</span><strong id="nota-modal-date"></strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Pemesan</span><strong id="nota-modal-customer"></strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Tujuan</span><strong id="nota-modal-city"></strong></div>
            <hr class="border-slate-200 my-1.5" />
            <div class="font-bold text-slate-900" id="nota-modal-item"></div>
            <div class="text-slate-600" id="nota-modal-dim"></div>
            <div class="flex justify-between text-emerald-700 font-semibold pt-1"><span>Ongkir Seluruh Indonesia</span><span>Rp 0 (GRATIS)</span></div>
            <div class="flex justify-between text-sm font-extrabold text-[#06135E] border-t border-slate-200 pt-2">
                <span>Total Harga Fix</span>
                <span id="nota-modal-total"></span>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-2">
            <a id="nota-modal-wa-link" href="#" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center rounded-full bg-[#168A45] py-3 px-4 text-sm font-extrabold text-white hover:bg-[#116E36]">
                Kirim Nota ke WhatsApp
            </a>
            <a id="nota-modal-full-link" href="#" class="flex items-center justify-center rounded-full border border-[#0A24B8] bg-[#EEF2FF] py-2.5 px-4 text-xs font-bold text-[#0A24B8]">
                Buka / Cetak Nota Lengkap (PDF)
            </a>
        </div>
    </div>
</div>
@endsection
