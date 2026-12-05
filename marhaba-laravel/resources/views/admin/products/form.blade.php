@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Produk' : 'Tambah Produk').' — Admin Marhaba Karpet')
@section('page_title', $isEdit ? 'Edit Produk: '.$product->name : 'Tambah Produk Karpet Baru')

@section('content')
<div class="rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-6 shadow-xs">
    <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode SKU *</label>
                <input type="text" name="sku" required value="{{ old('sku', $product->sku) }}" placeholder="MK-MSJ-004" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Karpet / Sajadah *</label>
                <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Harga *</label>
                <select name="unit_type" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach(($unitOptions ?? \App\Models\Product::unitSelectOptions()) as $unitKey => $unitText)
                        <option value="{{ $unitKey }}" @selected(old('unit_type', $product->unit_type) === $unitKey)>{{ $unitText }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-slate-500">
                    / m² = dikali luas, / m lari = dikali panjang meter, satuan lain (/ 0,5 m, / 25 cm, / 10 cm, / cm, / roll, / kodi, dll) = harga tetap per satuan × qty.
                </p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Stok *</label>
                <select name="stock_status" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm">
                    @foreach(['Tersedia', 'Pre-Order', 'Habis'] as $st)
                        <option value="{{ $st }}" @selected(old('stock_status', $product->stock_status) === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Ecer / Proyek (Rp) *</label>
                <input type="number" name="price_retail" min="100" required value="{{ old('price_retail', $product->price_retail) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Reseller / Jual Lagi (Rp) *</label>
                <input type="number" name="price_reseller" min="100" required value="{{ old('price_reseller', $product->price_reseller) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Minimal Qty Reseller *</label>
                <input type="number" name="min_reseller_qty" min="1" required value="{{ old('min_reseller_qty', $product->min_reseller_qty ?? 3) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Badge Label (Opsional)</label>
                <input type="text" name="badge" value="{{ old('badge', $product->badge) }}" placeholder="Terlaris Reseller" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ketebalan *</label>
                <input type="text" name="thickness" required value="{{ old('thickness', $product->thickness) }}" placeholder="Tebal 14 mm" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Bahan *</label>
                <input type="text" name="material" required value="{{ old('material', $product->material) }}" placeholder="Polypropylene Heatset Turki" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Asal *</label>
                <input type="text" name="origin" required value="{{ old('origin', $product->origin) }}" placeholder="Impor Asli Turki" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Baru (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Atau Path Gambar</label>
                <input type="text" name="image_path" value="{{ old('image_path', $product->image_path ?? 'images/ig/DRgl__akpe0_1.jpg') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Produk *</label>
                <textarea name="description" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pt-2">
            <button type="submit" class="rounded-full bg-[#0A24B8] px-6 py-2.5 text-sm font-extrabold text-white hover:bg-[#081C91] cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk Baru' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="rounded-full border border-slate-300 px-5 py-2.5 text-sm font-bold text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
