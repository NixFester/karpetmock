<!-- Modal / Mobile Bottom-Sheet Kalkulator Harga Fix -->
<div id="calc-modal" class="no-print fixed inset-0 z-50 hidden flex items-end md:items-center justify-center bg-slate-950/60 backdrop-blur-xs p-0 md:p-4" role="dialog" aria-modal="true" aria-labelledby="calc-product-name">
    <div data-modal-panel class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-t-3xl md:rounded-3xl bg-white shadow-2xl border border-[#DCE3F2]">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white/95 px-4 py-3 backdrop-blur-xs">
            <span class="inline-flex items-center rounded-full bg-[#F0F4FF] px-3 py-1 text-xs font-bold text-[#0D25C9]">Kalkulator Harga Fix & Nota</span>
            <button type="button" id="close-calc-modal" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-lg font-bold text-slate-700 hover:bg-slate-200 cursor-pointer" aria-label="Tutup">×</button>
        </div>

        <form id="calc-form" class="p-4 sm:p-6 space-y-4">
            <input type="hidden" id="calc-product-id" value="" />

            <div class="flex items-start gap-3.5 rounded-2xl border border-slate-200/80 bg-[#FAFAFC] p-3">
                <img id="calc-product-img" src="{{ asset('images/logo.jpg') }}" alt="" class="h-20 w-20 shrink-0 rounded-xl object-cover border border-slate-200" />
                <div class="min-w-0">
                    <span id="calc-product-badge" class="inline-block rounded-full bg-[#050A24] px-2.5 py-0.5 text-[10px] font-bold text-white"></span>
                    <h3 id="calc-product-name" class="mt-1 text-base font-extrabold text-slate-900 leading-snug"></h3>
                    <p id="calc-product-specs" class="mt-0.5 text-xs text-slate-600"></p>
                    <p id="calc-unit-price-readout" class="mt-1 text-sm font-extrabold text-[#0000FE]"></p>
                </div>
            </div>

            <!-- Tipe Pembeli -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">1. Tipe Harga Pembelian</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" data-calc-buyer="retail" class="rounded-xl border border-slate-200 py-2.5 px-3 text-xs font-bold transition cursor-pointer">
                        Pembeli Langsung (Ecer)
                    </button>
                    <button type="button" data-calc-buyer="reseller" class="rounded-xl border border-slate-200 py-2.5 px-3 text-xs font-bold transition cursor-pointer">
                        Reseller / Jual Lagi
                    </button>
                </div>
            </div>

            <!-- Mode Ukuran -->
            <div id="calc-size-mode-wrap">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">2. Cara Hitung Ukuran</label>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" data-calc-size-mode="standard" class="rounded-xl border border-slate-200 py-2 px-3 text-xs font-bold transition cursor-pointer">
                        Ukuran Standar / Roll
                    </button>
                    <button type="button" data-calc-size-mode="custom" class="rounded-xl border border-slate-200 py-2 px-3 text-xs font-bold transition cursor-pointer">
                        Ukuran Custom (m²)
                    </button>
                </div>
            </div>

            <!-- Ukuran Standar -->
            <div id="calc-standard-wrap">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Ukuran Tersedia</label>
                <div id="calc-standard-pills" class="grid grid-cols-1 sm:grid-cols-2 gap-2"></div>
            </div>

            <!-- Ukuran Custom -->
            <div id="calc-custom-wrap" class="hidden rounded-2xl border border-[#DCE3F2] bg-[#F6F8FC] p-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="calc-custom-width" class="block text-[11px] font-semibold text-slate-600 mb-1">Lebar (meter)</label>
                        <input type="number" id="calc-custom-width" min="0.05" max="50" step="0.05" value="2.0" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold" />
                    </div>
                    <div>
                        <label for="calc-custom-length" class="block text-[11px] font-semibold text-slate-600 mb-1">Panjang (meter)</label>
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

            <!-- Layanan Tambahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">3. Layanan Marhaba Karpet</label>
                <div class="space-y-1.5">
                    @foreach($addons as $addon)
                        <label class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs cursor-pointer hover:bg-slate-50">
                            <span class="flex items-center gap-2 font-medium text-slate-800">
                                <input type="checkbox" data-calc-addon value="{{ $addon->id }}" @checked($addon->is_free_promo) class="h-4 w-4 rounded accent-[#0A24B8]" />
                                <span>{{ $addon->name }}</span>
                            </span>
                            <span class="shrink-0 font-bold {{ $addon->is_free_promo ? 'text-emerald-700' : 'text-slate-700' }}">{{ $addon->rate_label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Qty & Data Pembeli -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label id="calc-qty-label" for="calc-qty" class="block text-xs font-bold text-slate-700 mb-1">Jumlah (Roll / Pcs)</label>
                    <div class="flex items-center overflow-hidden rounded-xl border border-slate-300">
                        <button type="button" id="calc-qty-minus" class="px-3 py-2 bg-slate-100 font-bold text-slate-700 cursor-pointer">−</button>
                        <input type="number" id="calc-qty" min="1" max="500" value="1" class="w-full text-center py-2 text-sm font-bold focus:outline-none" />
                        <button type="button" id="calc-qty-plus" class="px-3 py-2 bg-slate-100 font-bold text-slate-700 cursor-pointer">+</button>
                    </div>
                </div>
                <div>
                    <label for="calc-buyer-name" class="block text-xs font-bold text-slate-700 mb-1">Nama / Toko / Masjid</label>
                    <input type="text" id="calc-buyer-name" placeholder="Misal: H. Ahmad / Reseller" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
                <div>
                    <label for="calc-buyer-city" class="block text-xs font-bold text-slate-700 mb-1">Kota Tujuan (Free Ongkir)</label>
                    <input type="text" id="calc-buyer-city" placeholder="Misal: Bandung / Medan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
                </div>
            </div>
            <div>
                <label for="calc-buyer-phone" class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp Pembeli (Opsional)</label>
                <input type="text" id="calc-buyer-phone" placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <!-- Ringkasan Harga Fix -->
            <div class="rounded-2xl border border-[#DCE3F2] bg-[#EEF2FF] p-3.5 space-y-1.5 text-xs">
                <div class="flex justify-between text-slate-700">
                    <span>Ukuran (<span id="calc-summary-dim"></span>)</span>
                    <strong id="calc-summary-base">Rp 0</strong>
                </div>
                <div class="flex justify-between text-slate-700">
                    <span>Layanan Tambahan</span>
                    <strong id="calc-summary-addons">Rp 0</strong>
                </div>
                <div class="flex justify-between text-emerald-700 font-semibold">
                    <span>Ongkos Kirim Seluruh Indonesia</span>
                    <strong>GRATIS (Rp 0)</strong>
                </div>
                <div class="flex justify-between border-t border-[#CBD5F5] pt-2 text-base font-extrabold text-[#06135E]">
                    <span>Total Harga Fix</span>
                    <span id="calc-summary-total">Rp 0</span>
                </div>
            </div>

            <button type="submit" id="calc-submit-btn" class="w-full rounded-full bg-[#050A24] py-3.5 px-5 text-sm font-extrabold text-white shadow-md hover:bg-[#0000FE] transition cursor-pointer">
                Buat Nota Harga Fix & Lanjut ke WhatsApp
            </button>
        </form>
    </div>
</div>

<!-- Modal Preview Nota Setelah Submit -->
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
            <a id="nota-modal-wa-link" href="#" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-center rounded-full bg-[#168A45] py-3 px-4 text-sm font-extrabold text-white hover:bg-[#116E36]">
                Kirim Nota ke WhatsApp ({{ $settings['whatsapp_display'] ?? '0813 8079 4779' }})
            </a>
            <a id="nota-modal-full-link" href="#"
               class="flex items-center justify-center rounded-full border border-[#0A24B8] bg-[#EEF2FF] py-2.5 px-4 text-xs font-bold text-[#0A24B8] hover:bg-[#DBE4FF]">
                Buka / Cetak Nota Lengkap (PDF)
            </a>
        </div>
    </div>
</div>
