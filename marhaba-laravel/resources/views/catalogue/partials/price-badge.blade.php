@php
    $showRetail = $priceMode === 'retail' && (int) $product->price_retail > 0;
    $showReseller = $priceMode === 'reseller' && (int) $product->price_reseller > 0;
    $showBoth = $priceMode === 'both' && $product->hasPrice();
@endphp

<div class="pt-2 border-t flex items-center justify-between gap-2" style="border-color: var(--mag-line);">
    @if($showBoth)
        <div class="space-y-0.5 leading-tight">
            @if((int) $product->price_retail > 0)
                <div class="text-[8.5pt] font-extrabold" style="color: var(--mag-ink);">
                    Ecer: {{ \App\Models\Product::formatRupiah($product->price_retail) }} <span class="font-normal text-[7.5pt]" style="color: var(--mag-muted);">/ {{ $product->unitLabel() }}</span>
                </div>
            @endif
            @if((int) $product->price_reseller > 0)
                <div class="text-[8pt] font-bold" style="color: var(--mag-gold);">
                    Reseller: {{ \App\Models\Product::formatRupiah($product->price_reseller) }} <span class="font-normal text-[7pt]" style="color: var(--mag-muted);">/ {{ $product->unitLabel() }}</span>
                </div>
            @endif
        </div>
        <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}" target="_blank" rel="noopener noreferrer"
           class="shrink-0 rounded-full bg-[#168A45] px-2.5 py-1 text-[7.5pt] font-bold text-white">
            Pesan WA
        </a>
    @elseif($showRetail)
        <div class="leading-tight">
            <div class="text-[7pt] font-bold uppercase tracking-wider" style="color: var(--mag-muted);">Harga Ecer / Proyek</div>
            <div class="text-[10pt] font-extrabold" style="color: var(--mag-ink);">
                {{ \App\Models\Product::formatRupiah($product->price_retail) }} <span class="text-[7.5pt] font-normal" style="color: var(--mag-muted);">/ {{ $product->unitLabel() }}</span>
            </div>
        </div>
        <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}" target="_blank" rel="noopener noreferrer"
           class="shrink-0 rounded-full bg-[#168A45] px-2.5 py-1 text-[7.5pt] font-bold text-white">
            Pesan WA
        </a>
    @elseif($showReseller)
        <div class="leading-tight">
            <div class="text-[7pt] font-bold uppercase tracking-wider" style="color: var(--mag-gold);">Harga Reseller (Min. {{ $product->min_reseller_qty }})</div>
            <div class="text-[10pt] font-extrabold" style="color: var(--mag-ink);">
                {{ \App\Models\Product::formatRupiah($product->price_reseller) }} <span class="text-[7.5pt] font-normal" style="color: var(--mag-muted);">/ {{ $product->unitLabel() }}</span>
            </div>
        </div>
        <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}" target="_blank" rel="noopener noreferrer"
           class="shrink-0 rounded-full bg-[#168A45] px-2.5 py-1 text-[7.5pt] font-bold text-white">
            Pesan WA
        </a>
    @else
        <div class="leading-tight">
            <div class="text-[7pt] font-bold uppercase tracking-wider" style="color: var(--mag-muted);">Info Harga &amp; Grosir</div>
            <div class="text-[9pt] font-extrabold" style="color: var(--mag-accent);">Hubungi Admin</div>
        </div>
        <a href="{{ $product->buildWhatsappInquiryUrl($waNumber) }}" target="_blank" rel="noopener noreferrer"
           class="shrink-0 rounded-full bg-[#168A45] px-2.5 py-1 text-[7.5pt] font-bold text-white">
            Tanya Harga via WA
        </a>
    @endif
</div>
