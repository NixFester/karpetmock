<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'order_source',
        'buyer_type',
        'customer_name',
        'customer_phone',
        'customer_city',
        'customer_address',
        'subtotal',
        'addons_total',
        'discount_amount',
        'shipping_cost',
        'total_amount',
        'dp_amount',
        'status',
        'payment_status',
        'notes',
        'issued_at',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'addons_total' => 'integer',
        'discount_amount' => 'integer',
        'shipping_cost' => 'integer',
        'total_amount' => 'integer',
        'dp_amount' => 'integer',
        'issued_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function remainingBalance(): Attribute
    {
        return Attribute::get(fn (): int => max(0, (int) $this->total_amount - (int) $this->dp_amount));
    }

    public function buildWhatsappUrl(?string $whatsappNumber = null): string
    {
        $waNumber = preg_replace('/\D+/', '', $whatsappNumber ?: Setting::getValue('whatsapp_number', '6281380794779'));
        $notaUrl = route('nota.show', ['invoiceNumber' => $this->invoice_number]);
        $typeLabel = $this->buyer_type === 'reseller' ? 'Reseller / Grosir' : 'Pembeli Langsung';

        $lines = [
            "Halo Admin *Marhaba Karpet* (Binaan Al-Barkat),",
            $this->order_source === 'manual' ? "Berikut salinan *Nota Manual* transaksi:" : "Saya ingin konfirmasi pesanan *Nota Harga Fix*:",
            '',
            "No. Nota: *{$this->invoice_number}*",
            "Tipe Pembeli: {$typeLabel}",
            "Nama: {$this->customer_name}",
        ];

        if ($this->customer_city) {
            $lines[] = "Tujuan: {$this->customer_city}";
        }

        $lines[] = '';
        $lines[] = '*Rincian Barang:*';
        foreach ($this->items as $idx => $item) {
            $num = $idx + 1;
            $dim = $item->dimension_label ? " ({$item->dimension_label})" : '';
            $total = Product::formatRupiah($item->line_total);
            $lines[] = "{$num}. {$item->item_name}{$dim} × {$item->qty} = {$total}";
        }

        $lines[] = '';
        if ($this->discount_amount > 0) {
            $lines[] = 'Diskon: -'.Product::formatRupiah($this->discount_amount);
        }
        $lines[] = 'Ongkos Kirim: *FREE ONGKIR SELURUH INDONESIA (Rp 0)*';
        $lines[] = 'Total Tagihan: *'.Product::formatRupiah($this->total_amount).'*';

        if ($this->dp_amount > 0) {
            $lines[] = 'Uang Muka (DP): '.Product::formatRupiah($this->dp_amount);
            $lines[] = 'Sisa Tagihan: *'.Product::formatRupiah($this->remaining_balance).'*';
        }

        $lines[] = '';
        $lines[] = "Lihat / Cetak Nota: {$notaUrl}";

        return "https://wa.me/{$waNumber}?text=".rawurlencode(implode("\n", $lines));
    }
}
