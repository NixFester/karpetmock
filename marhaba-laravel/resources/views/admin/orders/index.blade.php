@extends('layouts.admin')

@section('title', 'Pesanan & Nota — Admin Marhaba Karpet')
@section('page_title', 'Daftar Pesanan & Nota Manual')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. nota / nama / kota..."
               class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs w-full sm:w-56" />
        <select name="source" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
            <option value="">Semua Sumber</option>
            <option value="storefront" @selected(request('source') === 'storefront')>Web Toko</option>
            <option value="manual" @selected(request('source') === 'manual')>Nota Manual</option>
        </select>
        <select name="buyer_type" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
            <option value="">Semua Pembeli</option>
            <option value="reseller" @selected(request('buyer_type') === 'reseller')>Reseller</option>
            <option value="retail" @selected(request('buyer_type') === 'retail')>Pembeli Langsung</option>
        </select>
        <button type="submit" class="rounded-full bg-[#0A24B8] px-4 py-2 text-xs font-bold text-white cursor-pointer">Filter</button>
    </form>

    <a href="{{ route('admin.manual-nota.create') }}" class="rounded-full bg-[#C99A3B] px-4 py-2.5 text-xs font-extrabold text-[#06135E] text-center">
        + Buat Nota Manual
    </a>
</div>

<div class="space-y-3">
    @forelse($orders as $order)
        <div class="rounded-2xl border border-[#DCE3F2] bg-white p-4 space-y-3 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-extrabold text-[#06135E]">{{ $order->invoice_number }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $order->order_source === 'manual' ? 'bg-[#FDF8EC] text-[#8B6214]' : 'bg-[#EEF2FF] text-[#0A24B8]' }}">
                            {{ $order->order_source === 'manual' ? 'Nota Manual' : 'Storefront' }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-700">
                            {{ $order->buyer_type === 'reseller' ? 'Reseller' : 'Ecer' }}
                        </span>
                    </div>
                    <div class="mt-1 text-sm font-bold text-slate-900">{{ $order->customer_name }}</div>
                    <div class="text-xs text-slate-500">
                        {{ $order->customer_city ?: '-' }} • {{ $order->customer_phone ?: 'Tanpa No. HP' }} • {{ $order->issued_at?->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                    </div>
                </div>

                <div class="sm:text-right">
                    <div class="text-base font-extrabold text-[#06135E]">{{ \App\Models\Product::formatRupiah($order->total_amount) }}</div>
                    @if($order->dp_amount > 0)
                        <div class="text-[11px] text-amber-700 font-semibold">DP {{ \App\Models\Product::formatRupiah($order->dp_amount) }} • Sisa {{ \App\Models\Product::formatRupiah($order->remaining_balance) }}</div>
                    @endif
                </div>
            </div>

            <div class="rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-700 space-y-1">
                @foreach($order->items as $item)
                    <div class="flex justify-between gap-2">
                        <span>• {{ $item->item_name }} ({{ $item->dimension_label }}) × {{ $item->qty }}</span>
                        <strong class="shrink-0">{{ \App\Models\Product::formatRupiah($item->line_total) }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold">
                        @foreach(['Baru', 'Dikonfirmasi WA', 'Diproses', 'Dikirim', 'Selesai', 'Batal'] as $st)
                            <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <select name="payment_status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold">
                        @foreach(['Belum Bayar', 'DP', 'Lunas'] as $pst)
                            <option value="{{ $pst }}" @selected($order->payment_status === $pst)>{{ $pst }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-full bg-[#0A24B8] px-3 py-1.5 text-xs font-bold text-white cursor-pointer">Simpan Status</button>
                </form>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('nota.show', ['invoiceNumber' => $order->invoice_number]) }}" class="rounded-full border border-[#0A24B8] bg-[#EEF2FF] px-3 py-1.5 text-xs font-bold text-[#0A24B8]">
                        Cetak Nota
                    </a>
                    @if($order->order_source === 'manual')
                        <a href="{{ route('admin.manual-nota.edit', $order) }}" class="rounded-full border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700">
                            Edit
                        </a>
                    @endif
                    <a href="{{ $order->buildWhatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-[#168A45] px-3 py-1.5 text-xs font-bold text-white">
                        Kirim WA
                    </a>
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus nota {{ $order->invoice_number }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-red-200 px-3 py-1.5 text-xs font-bold text-red-600 cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-[#DCE3F2] bg-white p-8 text-center text-xs text-slate-500">
            Belum ada pesanan yang sesuai filter.
        </div>
    @endforelse
</div>

<div>{{ $orders->links() }}</div>
@endsection
