@extends('layouts.admin')

@section('title', 'Pengaturan Toko — Admin Marhaba Karpet')
@section('page_title', 'Pengaturan Profil Toko & Showroom')

@section('content')
<div class="rounded-3xl border border-[#DCE3F2] bg-white p-5 sm:p-6 shadow-xs">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Toko *</label>
                <input type="text" name="store_name" required value="{{ old('store_name', $settings['store_name'] ?? 'Marhaba Karpet') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kebijakan Cabang *</label>
                <input type="text" name="branch_policy" required value="{{ old('branch_policy', $settings['branch_policy'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Tagline Toko *</label>
                <input type="text" name="store_tagline" required value="{{ old('store_tagline', $settings['store_tagline'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Profil Singkat (Al-Barkat & Reseller) *</label>
                <textarea name="store_profile" rows="3" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('store_profile', $settings['store_profile'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Domain Utama *</label>
                <input type="text" name="domain_primary" required value="{{ old('domain_primary', $settings['domain_primary'] ?? 'karpetmarhaba.com') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Domain Alternatif *</label>
                <input type="text" name="domain_secondary" required value="{{ old('domain_secondary', $settings['domain_secondary'] ?? 'karpetmarhaba.id') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp (Format 628...) *</label>
                <input type="text" name="whatsapp_number" required value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '6281380794779') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tampilan Nomor WhatsApp *</label>
                <input type="text" name="whatsapp_display" required value="{{ old('whatsapp_display', $settings['whatsapp_display'] ?? '0813 8079 4779') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Instagram Handle *</label>
                <input type="text" name="instagram_handle" required value="{{ old('instagram_handle', $settings['instagram_handle'] ?? '@tanahabangkarpets') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Instagram *</label>
                <input type="url" name="instagram_url" required value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jam Operasional *</label>
                <input type="text" name="operating_hours" required value="{{ old('operating_hours', $settings['operating_hours'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Layanan Pengiriman *</label>
                <input type="text" name="shipping_policy" required value="{{ old('shipping_policy', $settings['shipping_policy'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $settings['email'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Showroom *</label>
                <input type="text" name="address" required value="{{ old('address', $settings['address'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">URL Embed Google Maps (src iframe) *</label>
                <input type="url" name="gmaps_embed_url" required value="{{ old('gmaps_embed_url', $settings['gmaps_embed_url'] ?? '') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs" />
            </div>
        </div>

        <button type="submit" class="rounded-full bg-[#0A24B8] px-6 py-2.5 text-sm font-extrabold text-white hover:bg-[#081C91] cursor-pointer">
            Simpan Pengaturan Toko
        </button>
    </form>
</div>
@endsection
