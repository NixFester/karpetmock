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

        <div class="rounded-2xl border border-[#DBE4FF] bg-[#F5F7FF] px-4 py-3 text-xs text-slate-700">
            <strong class="text-[#06135E]">Info Harga Produk:</strong> Kolom harga bersifat opsional (<strong>bisa dikosongkan</strong>). Jika dikosongkan, produk akan tampil dengan keterangan <span class="font-semibold text-[#0A24B8]">"Hubungi Admin"</span> &amp; tombol <span class="font-semibold text-[#168A45]">"Tanya Harga via WA"</span> di website, sementara harga transaksi tetap dapat diisi bebas saat membuat <strong>Nota Manual</strong>.
        </div>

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
                <input type="text" name="sku" required value="{{ old('sku', $product->sku) }}" placeholder="MK-MSJ-004" class="w-full rounded-xl border {{ $errors->has('sku') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} px-3 py-2 text-sm" />
                @error('sku')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Karpet / Sajadah *</label>
                <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Penjualan *</label>
                <select name="unit_type" required class="w-full rounded-xl border {{ $errors->has('unit_type') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} bg-white px-3 py-2 text-sm">
                    @foreach(($unitOptions ?? \App\Models\Product::unitSelectOptions()) as $unitKey => $unitText)
                        <option value="{{ $unitKey }}" @selected(old('unit_type', $product->unit_type) === $unitKey)>{{ $unitText }}</option>
                    @endforeach
                </select>
                @error('unit_type')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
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
            @php
                $retailVal = old('price_retail', $product->price_retail ?: null);
                $retailDisplay = is_numeric($retailVal)
                    ? ((int) $retailVal > 0 ? number_format((int) $retailVal, 0, ',', '.') : '')
                    : $retailVal;
                $resellerVal = old('price_reseller', $product->price_reseller ?: null);
                $resellerDisplay = is_numeric($resellerVal)
                    ? ((int) $resellerVal > 0 ? number_format((int) $resellerVal, 0, ',', '.') : '')
                    : $resellerVal;
                $minQtyVal = old('min_reseller_qty', $product->exists ? ($product->min_reseller_qty ?: null) : null);
            @endphp
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Ecer / Proyek (Rp) <span class="font-normal text-slate-500">(Opsional — bisa dikosongkan)</span></label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                    <input type="text" name="price_retail" inputmode="numeric" autocomplete="off" data-rupiah-input value="{{ $retailDisplay }}" placeholder="Bisa dikosongkan (mis. 350.000)" class="w-full rounded-xl border {{ $errors->has('price_retail') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} pl-10 pr-3 py-2 text-sm font-bold" />
                </div>
                @error('price_retail')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-[11px] text-slate-500">Bisa dikosongkan jika harga ditanyakan via WA. Ketik angka saja (mis. 100000), otomatis tampil 100.000.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Reseller / Jual Lagi (Rp) <span class="font-normal text-slate-500">(Opsional — bisa dikosongkan)</span></label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                    <input type="text" name="price_reseller" inputmode="numeric" autocomplete="off" data-rupiah-input value="{{ $resellerDisplay }}" placeholder="Bisa dikosongkan (mis. 280.000)" class="w-full rounded-xl border {{ $errors->has('price_reseller') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} pl-10 pr-3 py-2 text-sm font-bold" />
                </div>
                @error('price_reseller')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-[11px] text-slate-500">Bisa dikosongkan jika harga ditanyakan via WA. Ketik angka saja (mis. 100000), otomatis tampil 100.000.</p>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Minimal Qty Reseller <span class="font-normal text-slate-500">(Opsional — bisa dikosongkan)</span></label>
                <input type="number" name="min_reseller_qty" min="1" value="{{ $minQtyVal }}" placeholder="Default: 3" class="w-full rounded-xl border {{ $errors->has('min_reseller_qty') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} px-3 py-2 text-sm" />
                @error('min_reseller_qty')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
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
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="w-full rounded-xl border {{ $errors->has('sort_order') ? 'border-red-400 bg-red-50/40' : 'border-slate-300' }} px-3 py-2 text-sm" />
                @error('sort_order')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Baru (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" class="w-full rounded-xl border {{ $errors->has('image_file') ? 'border-red-400 bg-red-50/40' : 'border-slate-300 bg-slate-50' }} px-3 py-1.5 text-xs" />
                @error('image_file')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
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
