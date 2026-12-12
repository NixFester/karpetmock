@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Nota Manual' : 'Buat Nota Manual').' — Marhaba Karpet')
@section('page_title', $isEdit ? 'Edit Nota Manual '.$order->invoice_number : 'Buat Nota Manual Baru')

@section('content')
@php
    $productsPayload = $products->map(fn ($p) => [
        'id' => $p->id,
        'sku' => $p->sku,
        'name' => $p->name,
        'unit_label' => $p->unitLabel(),
        'price_retail' => $p->price_retail,
        'price_reseller' => $p->price_reseller,
        'standard_sizes_json' => $p->standard_sizes_json,
    ])->values();

    $initialItemsPayload = $order->items?->map(fn ($item) => [
        'product_id' => $item->product_id,
        'item_name' => $item->item_name,
        'dimension_label' => $item->dimension_label,
        'qty' => $item->qty,
        'unit_price' => $item->unit_price,
    ])->values() ?? collect();
@endphp

<div id="manual-nota-builder"
     data-products='@json($productsPayload)'
     data-initial-items='@json($initialItemsPayload)'
     class="rounded-3xl border border-[#DCE3F2] bg-white p-4 sm:p-6 shadow-xs space-y-5">

    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-extrabold text-[#06135E]">{{ $isEdit ? 'Edit Nota Manual '.$order->invoice_number : 'Form Nota Manual Toko (Showroom / WhatsApp / Reseller)' }}</h2>
        <p class="text-xs text-slate-500">Catat transaksi negosiasi langsung dengan reseller atau pembeli showroom, otomatis hitung DP, diskon, dan Free Ongkir untuk dicetak atau dikirim ke WhatsApp.</p>
    </div>

    <form action="{{ $isEdit ? route('admin.manual-nota.update', $order) : route('admin.manual-nota.store') }}" method="POST" class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <div>
                <label for="manual-buyer-type" class="block text-xs font-bold text-slate-700 mb-1">Tipe Pembeli *</label>
                <select id="manual-buyer-type" name="buyer_type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold">
                    <option value="reseller" @selected(old('buyer_type', $order->buyer_type) === 'reseller')>Reseller / Jual Lagi (Binaan Al-Barkat)</option>
                    <option value="retail" @selected(old('buyer_type', $order->buyer_type) === 'retail')>Pembeli Langsung / Proyek</option>
                </select>
            </div>
            <div>
                <label for="customer_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Pembeli / Toko / DKM *</label>
                <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name', $order->customer_name) }}"
                       placeholder="Contoh: H. Ridwan / Toko Karpet Berkah" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label for="customer_phone" class="block text-xs font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}"
                       placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label for="customer_city" class="block text-xs font-bold text-slate-700 mb-1">Kota Tujuan (Free Ongkir)</label>
                <input type="text" id="customer_city" name="customer_city" value="{{ old('customer_city', $order->customer_city) }}"
                       placeholder="Contoh: Surabaya, Jawa Timur" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label for="customer_address" class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap (Opsional)</label>
                <input type="text" id="customer_address" name="customer_address" value="{{ old('customer_address', $order->customer_address) }}"
                       placeholder="Alamat pengiriman / ekspedisi tujuan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
        </div>

        <!-- Daftar Barang Nota Manual -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-[#06135E]">Daftar Barang di Nota</h3>
                <button type="button" id="add-manual-item-btn" class="rounded-full bg-[#EEF2FF] border border-[#0A24B8] px-3.5 py-1.5 text-xs font-bold text-[#0A24B8] hover:bg-[#DBE4FF] cursor-pointer">
                    + Tambah Baris Barang
                </button>
            </div>
            <div id="manual-items-container" class="space-y-3"></div>
        </div>

        <!-- Diskon, DP, Status & Catatan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-2">
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @php
                    $discountVal = old('discount_amount', $order->discount_amount ?? 0);
                    $discountDisplay = is_numeric($discountVal) ? number_format((int) $discountVal, 0, ',', '.') : $discountVal;
                    $dpVal = old('dp_amount', $order->dp_amount ?? 0);
                    $dpDisplay = is_numeric($dpVal) ? number_format((int) $dpVal, 0, ',', '.') : $dpVal;
                @endphp
                <div>
                    <label for="manual-discount" class="block text-xs font-bold text-slate-700 mb-1">Diskon / Potongan (Rp)</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah-input id="manual-discount" name="discount_amount" value="{{ $discountDisplay }}"
                               class="w-full rounded-xl border border-slate-300 pl-10 pr-3 py-2 text-sm font-semibold" />
                    </div>
                </div>
                <div>
                    <label for="manual-dp" class="block text-xs font-bold text-slate-700 mb-1">Uang Muka / DP Diterima (Rp)</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah-input id="manual-dp" name="dp_amount" value="{{ $dpDisplay }}"
                               class="w-full rounded-xl border border-slate-300 pl-10 pr-3 py-2 text-sm font-semibold" />
                    </div>
                </div>
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Pesanan</label>
                    <select id="status" name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                        @foreach(['Baru', 'Dikonfirmasi WA', 'Diproses', 'Dikirim', 'Selesai', 'Batal'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $order->status) === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="payment_status" class="block text-xs font-bold text-slate-700 mb-1">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                        @foreach(['Belum Bayar', 'DP', 'Lunas'] as $pst)
                            <option value="{{ $pst }}" @selected(old('payment_status', $order->payment_status) === $pst)>{{ $pst }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Nota</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Misal: Free obras, bonus sajadah imam, kirim via ekspedisi..."
                              class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('notes', $order->notes) }}</textarea>
                </div>
            </div>

            <div class="lg:col-span-5 rounded-2xl border border-[#DBE4FF] bg-[#EEF2FF] p-4 space-y-2 text-xs self-start">
                <div class="text-sm font-extrabold text-[#06135E]">Ringkasan Nota Manual</div>
                <div class="flex justify-between text-slate-700"><span>Subtotal Barang</span><strong id="manual-subtotal-preview">Rp 0</strong></div>
                <div class="flex justify-between text-emerald-700 font-bold"><span>Ongkir Seluruh Indonesia</span><span>Rp 0 (GRATIS)</span></div>
                <div class="flex justify-between border-t border-[#CBD5F5] pt-2 text-base font-extrabold text-[#06135E]">
                    <span>Total Tagihan</span>
                    <span id="manual-total-preview">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm font-extrabold text-amber-700">
                    <span>Sisa Pelunasan</span>
                    <span id="manual-sisa-preview">Rp 0</span>
                </div>
                <button type="submit" class="mt-2 w-full rounded-full bg-[#0A24B8] py-3 px-4 text-sm font-extrabold text-white hover:bg-[#081C91] cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan Nota Manual' : 'Simpan & Cetak Nota Manual' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
