@extends('layouts.admin')

@section('title', 'Produk & Harga Reseller — Admin Marhaba Karpet')
@section('page_title', 'Kelola Produk & Harga Reseller')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <p class="text-xs text-slate-600">Atur harga ecer, harga reseller (jual lagi), dan status stok katalog Marhaba Karpet.</p>
    <div class="flex items-center gap-2 shrink-0">
        <a href="{{ route('admin.catalogue.index') }}" class="rounded-full border border-[#C99A3B] bg-[#FDF8EC] px-4 py-2.5 text-xs font-extrabold text-[#7D5711] hover:bg-[#F7EBCF]">
            Katalog Majalah
        </a>
        <a href="{{ route('admin.products.create') }}" class="rounded-full bg-[#0A24B8] px-4 py-2.5 text-xs font-extrabold text-white hover:bg-[#081C91]">
            + Tambah Produk
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    @foreach($products as $product)
        <div class="rounded-2xl border border-[#DCE3F2] bg-white p-3.5 flex gap-3.5 shadow-xs">
            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-22 w-22 shrink-0 rounded-xl object-cover border border-slate-100" />
            <div class="flex-1 min-w-0 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold text-[#0A24B8] uppercase">{{ $product->category?->name }} • {{ $product->sku }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $product->stock_status === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $product->stock_status }}</span>
                    </div>
                    <h3 class="mt-0.5 text-sm font-bold text-slate-900 line-clamp-1">{{ $product->name }}</h3>
                    <div class="mt-1 flex flex-wrap gap-3 text-xs">
                        @if($product->hasPrice())
                            <span>Ecer: <strong class="text-[#06135E]">{{ \App\Models\Product::formatRupiah($product->price_retail) }}</strong>/{{ $product->unitLabel() }}</span>
                            <span>Reseller: <strong class="text-[#8B6214]">{{ \App\Models\Product::formatRupiah($product->price_reseller) }}</strong>/{{ $product->unitLabel() }}</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                Harga: Hubungi Admin (Tanya via WA)
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-2.5 flex items-center gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-full border border-[#0A24B8] bg-[#EEF2FF] px-3 py-1 text-xs font-bold text-[#0A24B8]">
                        Edit Produk
                    </a>
                    <a href="{{ route('storefront.product', ['product' => $product->slug]) }}" target="_blank" class="rounded-full border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">
                        Lihat Web
                    </a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-red-200 px-3 py-1 text-xs font-semibold text-red-600 cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
