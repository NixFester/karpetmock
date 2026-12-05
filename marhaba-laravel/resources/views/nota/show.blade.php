@extends('layouts.app')

@section('title', 'Nota '.$order->invoice_number.' — '.($settings['store_name'] ?? 'Marhaba Karpet'))

@section('content')
<div class="nota-page-shell mx-auto max-w-4xl px-4 py-6 sm:py-8 space-y-4">
    @if(session('success'))
        <div class="no-print rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="no-print flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('storefront.index') }}" class="text-xs font-bold text-[#0D25C9] hover:underline">← Kembali ke Toko</a>
        <div class="flex flex-wrap gap-2">
            @auth
                @if($order->order_source === 'manual')
                    <a href="{{ route('admin.manual-nota.edit', $order) }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                        Edit Nota Manual
                    </a>
                @endif
                <a href="{{ route('admin.orders.index') }}" class="rounded-full border border-[#DDE5FF] bg-[#F0F4FF] px-4 py-2 text-xs font-bold text-[#0D25C9]">
                    Daftar Pesanan Admin
                </a>
            @endauth
            <button type="button" onclick="window.print()" class="rounded-full border border-[#050A24] bg-white px-4 py-2 text-xs font-bold text-[#050A24] hover:bg-[#F0F4FF] cursor-pointer">
                Cetak / Simpan Nota PDF
            </button>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-[#168A45] px-4 py-2 text-xs font-extrabold text-white hover:bg-[#116E36]">
                Kirim Nota ke WhatsApp
            </a>
        </div>
    </div>

    <!-- ==================================================================== -->
    <!-- 1. TAMPILAN PREVIEW LAYAR (STYLIZED MODERN)                          -->
    <!-- ==================================================================== -->
    <article class="nota-screen-preview rounded-3xl border border-slate-200/80 bg-white p-5 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b-2 border-[#050A24] pb-5">
            <div class="flex items-start gap-3.5">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Marhaba Karpet" class="h-14 w-14 shrink-0 rounded-xl ring-1 ring-[#0000FE]/20" />
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-[#050A24]">{{ $settings['store_name'] ?? 'Marhaba Karpet' }}</h1>
                    <p class="text-xs font-bold text-[#0D25C9]">Binaan Al-Barkat • Reseller &amp; Distributor Karpet Masjid, Kantor, Permadani</p>
                    <p class="mt-1 text-[11px] text-slate-600 max-w-md">{{ $settings['address'] ?? 'Jl. K.H. Mas Mansyur No.24, Tanah Abang, Jakarta Pusat' }}</p>
                    <p class="text-[11px] text-slate-600">
                        WA: <strong>{{ $settings['whatsapp_display'] ?? '0813 8079 4779' }}</strong> •
                        Web: <strong>{{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }}</strong> •
                        IG: {{ $settings['instagram_handle'] ?? '@tanahabangkarpets' }}
                    </p>
                </div>
            </div>

            <div class="sm:text-right shrink-0 space-y-1">
                <span class="inline-block rounded-full px-3 py-1 text-[11px] font-extrabold uppercase {{ $order->order_source === 'manual' ? 'bg-[#FDF8EC] text-[#8B6214] border border-[#EBD6A7]' : 'bg-[#F0F4FF] text-[#0D25C9] border border-[#DDE5FF]' }}">
                    {{ $order->order_source === 'manual' ? 'NOTA MANUAL TOKO' : 'NOTA HARGA FIX' }}
                </span>
                <div class="text-base font-extrabold text-[#050A24]">{{ $order->invoice_number }}</div>
                <div class="text-xs text-slate-500">{{ $order->issued_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-2xl border border-slate-200/80 bg-[#FAFAFC] p-4 text-xs">
            <div class="space-y-1">
                <div class="text-[11px] uppercase tracking-wider font-semibold text-slate-400">Kepada Yth / Pemesan</div>
                <div class="text-sm font-extrabold text-slate-900">{{ $order->customer_name }}</div>
                @if($order->customer_phone)
                    <div class="text-slate-600">HP / WA: {{ $order->customer_phone }}</div>
                @endif
                <div class="text-slate-600">
                    Tipe: <strong>{{ $order->buyer_type === 'reseller' ? 'Reseller / Grosir (Binaan Al-Barkat)' : 'Pembeli Langsung' }}</strong>
                </div>
            </div>
            <div class="space-y-1 sm:text-right">
                <div class="text-[11px] uppercase tracking-wider font-semibold text-slate-400">Tujuan Pengiriman &amp; Status</div>
                <div class="font-bold text-slate-900">{{ $order->customer_city ?: 'Seluruh Indonesia' }}</div>
                @if($order->customer_address)
                    <div class="text-slate-600">{{ $order->customer_address }}</div>
                @endif
                <div>
                    Status: <span class="font-bold text-[#0D25C9]">{{ $order->status }}</span> •
                    Pembayaran: <span class="font-bold {{ $order->payment_status === 'Lunas' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->payment_status }}</span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-200 text-[11px] uppercase tracking-wider text-slate-500">
                        <th class="py-2.5 pr-3">Nama Barang &amp; Ukuran</th>
                        <th class="py-2.5 px-2 text-center">Qty</th>
                        <th class="py-2.5 px-2 text-right">Harga Satuan</th>
                        <th class="py-2.5 pl-2 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 pr-3 align-top">
                                <div class="font-bold text-slate-900">{{ $item->item_name }}</div>
                                @if($item->dimension_label)
                                    <div class="text-xs text-slate-500">{{ $item->dimension_label }}</div>
                                @endif
                                @if(!empty($item->addons_json))
                                    <ul class="mt-1 space-y-0.5 text-[11px] text-emerald-700">
                                        @foreach($item->addons_json as $addon)
                                            <li>+ {{ $addon['name'] ?? '' }} ({{ ($addon['amount'] ?? 0) > 0 ? \App\Models\Product::formatRupiah($addon['amount']) : 'GRATIS' }})</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-center align-top font-semibold">{{ $item->qty }}</td>
                            <td class="py-3 px-2 text-right align-top">
                                {{ \App\Models\Product::formatRupiah($item->unit_price) }}@if($order->order_source === 'storefront' && $item->product)<span class="text-[10px] text-slate-500"> / {{ $item->product->unitLabel() }}</span>@endif
                            </td>
                            <td class="py-3 pl-2 text-right align-top font-bold text-slate-900">{{ \App\Models\Product::formatRupiah($item->line_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-col sm:flex-row justify-between gap-6 border-t-2 border-slate-200 pt-4">
            <div class="text-xs text-slate-600 max-w-sm space-y-1.5">
                @if($order->notes)
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-2.5">
                        <strong class="text-slate-800">Catatan:</strong> {{ $order->notes }}
                    </div>
                @endif
                <p><strong>Cabang:</strong> {{ $settings['branch_policy'] ?? 'Hanya 1 Showroom Pusat (Tidak Buka Cabang Lain)' }}</p>
                <p><strong>Jam Buka:</strong> {{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB Setiap Hari' }}</p>
            </div>

            <div class="w-full sm:w-80 space-y-1.5 text-xs rounded-2xl border border-[#DDE5FF] bg-[#F0F4FF]/60 p-4">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Barang</span>
                    <strong>{{ \App\Models\Product::formatRupiah($order->subtotal) }}</strong>
                </div>
                @if($order->addons_total > 0)
                    <div class="flex justify-between text-slate-600">
                        <span>Layanan Tambahan</span>
                        <strong>{{ \App\Models\Product::formatRupiah($order->addons_total) }}</strong>
                    </div>
                @endif
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-red-600">
                        <span>Diskon / Potongan</span>
                        <strong>-{{ \App\Models\Product::formatRupiah($order->discount_amount) }}</strong>
                    </div>
                @endif
                <div class="flex justify-between text-emerald-700 font-bold">
                    <span>Ongkir Seluruh Indonesia</span>
                    <span>Rp 0 (GRATIS)</span>
                </div>
                <div class="flex justify-between border-t border-slate-300 pt-2 text-base font-extrabold text-[#050A24]">
                    <span>Total Tagihan</span>
                    <span>{{ \App\Models\Product::formatRupiah($order->total_amount) }}</span>
                </div>
                @if($order->dp_amount > 0)
                    <div class="flex justify-between text-slate-700 pt-1">
                        <span>Uang Muka (DP)</span>
                        <strong>{{ \App\Models\Product::formatRupiah($order->dp_amount) }}</strong>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-amber-700">
                        <span>Sisa Pelunasan</span>
                        <span>{{ \App\Models\Product::formatRupiah($order->remaining_balance) }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 pt-6 text-center text-xs text-slate-600 border-t border-dashed border-slate-200">
            <div>
                <div>Penerima / Pembeli,</div>
                <div class="mt-12 border-t border-slate-300 pt-1 font-bold text-slate-800">{{ $order->customer_name }}</div>
            </div>
            <div>
                <div>Hormat Kami,</div>
                <div class="mt-12 border-t border-slate-300 pt-1 font-bold text-[#050A24]">{{ $settings['store_name'] ?? 'Marhaba Karpet' }} (Tanah Abang)</div>
            </div>
        </div>
    </article>

    <!-- ==================================================================== -->
    <!-- 2. VERSI CETAK / PDF ONLY (PADAT, TANPA MARGIN, TANPA BORDER TEBAL)   -->
    <!-- ==================================================================== -->
    <div class="nota-print-only nota-plain">
        <div class="flex items-start justify-between gap-2 border-b border-black pb-1">
            <div class="flex items-start gap-2">
                <img src="{{ asset('images/logo.jpg') }}" alt="MK" class="h-6 w-6 shrink-0 object-cover" />
                <div class="leading-tight">
                    <div class="text-[12px] font-bold uppercase">{{ $settings['store_name'] ?? 'Marhaba Karpet' }} (Binaan Al-Barkat)</div>
                    <div class="text-[10px]">{{ $settings['address'] ?? 'Jl. K.H. Mas Mansyur No.24, Tanah Abang, Jakarta Pusat 10240' }}</div>
                    <div class="text-[10px]">WA: {{ $settings['whatsapp_display'] ?? '0813 8079 4779' }} | {{ $settings['domain_primary'] ?? 'karpetmarhaba.com' }} | IG: {{ $settings['instagram_handle'] ?? '@tanahabangkarpets' }}</div>
                </div>
            </div>
            <div class="text-right shrink-0 leading-tight">
                <div class="text-[11px] font-bold uppercase">{{ $order->order_source === 'manual' ? 'NOTA MANUAL' : 'NOTA PESANAN' }}: {{ $order->invoice_number }}</div>
                <div class="text-[10px]">{{ $order->issued_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</div>
                <div class="text-[10px]">Status: {{ $order->status }} | {{ $order->payment_status }}</div>
            </div>
        </div>

        <div class="py-1 border-b border-black text-[10.5px] leading-tight">
            <strong>Kepada:</strong> {{ $order->customer_name }} ({{ $order->buyer_type === 'reseller' ? 'Reseller' : 'Langsung' }})
            @if($order->customer_phone) | <strong>HP:</strong> {{ $order->customer_phone }} @endif
            | <strong>Tujuan:</strong> {{ $order->customer_city ?: 'Seluruh Indonesia' }}@if($order->customer_address), {{ $order->customer_address }}@endif
        </div>

        <table class="nota-plain-table mt-1">
            <thead>
                <tr>
                    <th class="text-center w-7">No</th>
                    <th class="text-left">Barang / Ukuran</th>
                    <th class="text-center w-10">Qty</th>
                    <th class="text-right w-24">Harga</th>
                    <th class="text-right w-24">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $idx => $item)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <span class="font-bold">{{ $item->item_name }}</span>@if($item->dimension_label) — <span>{{ $item->dimension_label }}</span>@endif
                            @if(!empty($item->addons_json))
                                <div class="text-[9.5px]">
                                    @foreach($item->addons_json as $addon)
                                        + {{ $addon['name'] ?? '' }} ({{ ($addon['amount'] ?? 0) > 0 ? \App\Models\Product::formatRupiah($addon['amount']) : 'GRATIS' }})@if(!$loop->last); @endif
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-right">{{ \App\Models\Product::formatRupiah($item->unit_price) }}@if($order->order_source === 'storefront' && $item->product)/{{ $item->product->unitLabel() }}@endif</td>
                        <td class="text-right font-bold">{{ \App\Models\Product::formatRupiah($item->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-1 pt-1 border-t border-black flex items-start justify-between gap-4 text-[10.5px] leading-tight">
            <div class="flex-1 space-y-1">
                @if($order->notes)
                    <div><strong>Catatan:</strong> {{ $order->notes }}</div>
                @endif
                <div class="text-[9.5px]">{{ $settings['branch_policy'] ?? 'Hanya 1 Showroom Pusat (Tanah Abang)' }} • Buka {{ $settings['operating_hours'] ?? '06.00 – 20.00 WIB Setiap Hari' }}</div>
                <div class="pt-1 grid grid-cols-2 gap-4 text-center text-[10px]">
                    <div>
                        <div>Penerima,</div>
                        <div class="mt-6 border-t border-black pt-0.5 font-bold">{{ $order->customer_name }}</div>
                    </div>
                    <div>
                        <div>Hormat Kami,</div>
                        <div class="mt-6 border-t border-black pt-0.5 font-bold">{{ $settings['store_name'] ?? 'Marhaba Karpet' }}</div>
                    </div>
                </div>
            </div>

            <table class="w-56 shrink-0 border-collapse text-[10.5px]">
                <tr>
                    <td class="py-0.5">Subtotal</td>
                    <td class="py-0.5 text-right font-bold">{{ \App\Models\Product::formatRupiah($order->subtotal) }}</td>
                </tr>
                @if($order->addons_total > 0)
                    <tr>
                        <td class="py-0.5">Layanan</td>
                        <td class="py-0.5 text-right font-bold">{{ \App\Models\Product::formatRupiah($order->addons_total) }}</td>
                    </tr>
                @endif
                @if($order->discount_amount > 0)
                    <tr>
                        <td class="py-0.5">Diskon</td>
                        <td class="py-0.5 text-right font-bold">-{{ \App\Models\Product::formatRupiah($order->discount_amount) }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="py-0.5">Ongkir</td>
                    <td class="py-0.5 text-right font-bold">Rp 0 (GRATIS)</td>
                </tr>
                <tr class="border-t border-b border-black font-bold text-[11.5px]">
                    <td class="py-0.5">TOTAL</td>
                    <td class="py-0.5 text-right">{{ \App\Models\Product::formatRupiah($order->total_amount) }}</td>
                </tr>
                @if($order->dp_amount > 0)
                    <tr>
                        <td class="py-0.5">DP</td>
                        <td class="py-0.5 text-right">{{ \App\Models\Product::formatRupiah($order->dp_amount) }}</td>
                    </tr>
                    <tr class="font-bold">
                        <td class="py-0.5">Sisa</td>
                        <td class="py-0.5 text-right">{{ \App\Models\Product::formatRupiah($order->remaining_balance) }}</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
