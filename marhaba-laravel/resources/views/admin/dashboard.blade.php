@extends('layouts.admin')

@section('title', 'Ringkasan Admin — Marhaba Karpet')
@section('page_title', 'Ringkasan Toko & Pesanan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h2 class="text-xl font-extrabold text-[#06135E]">Halo, Admin Marhaba Karpet</h2>
        <p class="text-xs text-slate-600">Pantau pesanan online, buat Nota Manual showroom, dan atur harga Reseller Binaan Al-Barkat.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.manual-nota.create') }}" class="rounded-full bg-[#0A24B8] px-4 py-2.5 text-xs font-extrabold text-white hover:bg-[#081C91]">
            + Buat Nota Manual
        </a>
        <a href="{{ route('admin.products.create') }}" class="rounded-full border border-[#0A24B8] bg-white px-4 py-2.5 text-xs font-bold text-[#0A24B8] hover:bg-[#EEF2FF]">
            + Tambah Karpet
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4">
        <div class="text-xs font-semibold text-slate-500">Total Nota / Pesanan</div>
        <div class="mt-1 text-2xl font-extrabold text-[#06135E]">{{ $stats['total_orders'] }}</div>
        <div class="mt-1 text-[11px] font-semibold text-amber-700">{{ $stats['new_orders'] }} pesanan baru</div>
    </div>
    <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4">
        <div class="text-xs font-semibold text-slate-500">Total Omzet Tercatat</div>
        <div class="mt-1 text-xl sm:text-2xl font-extrabold text-[#0A24B8]">{{ \App\Models\Product::formatRupiah($stats['total_revenue']) }}</div>
        <div class="mt-1 text-[11px] text-emerald-700 font-semibold">Free Ongkir Seluruh Indonesia</div>
    </div>
    <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4">
        <div class="text-xs font-semibold text-slate-500">Nota Manual Dibuat</div>
        <div class="mt-1 text-2xl font-extrabold text-[#8B6214]">{{ $stats['manual_notas'] }}</div>
        <div class="mt-1 text-[11px] text-slate-500">{{ $stats['reseller_orders'] }} transaksi reseller</div>
    </div>
    <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4">
        <div class="text-xs font-semibold text-slate-500">Katalog Aktif</div>
        <div class="mt-1 text-2xl font-extrabold text-[#06135E]">{{ $stats['active_products'] }}</div>
        <div class="mt-1 text-[11px] text-slate-500">Siap jual & harga reseller</div>
    </div>
</div>

<!-- Recent Orders -->
<div class="rounded-3xl border border-[#DCE3F2] bg-white p-4 sm:p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-base font-extrabold text-[#06135E]">Pesanan & Nota Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#0A24B8] hover:underline">Lihat Semua →</a>
    </div>

    <div class="space-y-3">
        @forelse($recentOrders as $order)
            <div class="rounded-2xl border border-slate-200 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-extrabold text-[#06135E]">{{ $order->invoice_number }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $order->order_source === 'manual' ? 'bg-[#FDF8EC] text-[#8B6214]' : 'bg-[#EEF2FF] text-[#0A24B8]' }}">
                            {{ $order->order_source === 'manual' ? 'Nota Manual' : 'Web Toko' }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                            {{ $order->buyer_type === 'reseller' ? 'Reseller' : 'Ecer' }}
                        </span>
                    </div>
                    <div class="text-sm font-bold text-slate-900">{{ $order->customer_name }}</div>
                    <div class="text-xs text-slate-500">{{ $order->customer_city }} • {{ $order->items->count() }} item • {{ $order->issued_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }}</div>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:text-right">
                    <div class="mr-2">
                        <div class="text-sm font-extrabold text-[#06135E]">{{ \App\Models\Product::formatRupiah($order->total_amount) }}</div>
                        <div class="text-[11px] font-bold {{ $order->payment_status === 'Lunas' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $order->status }} • {{ $order->payment_status }}</div>
                    </div>
                    <a href="{{ route('nota.show', ['invoiceNumber' => $order->invoice_number]) }}" class="rounded-full border border-[#0A24B8] bg-[#EEF2FF] px-3 py-1.5 text-xs font-bold text-[#0A24B8]">
                        Lihat / Cetak Nota
                    </a>
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada transaksi tercatat.</p>
        @endforelse
    </div>
</div>
@endsection
