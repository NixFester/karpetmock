<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SampleOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $masjid = Product::query()->where('slug', 'karpet-masjid-turki-marun-polkadot-emas')->first();
        $kantor = Product::query()->where('slug', 'karpet-kantor-lounge-geometris-abu-silver')->first();
        $persia = Product::query()->where('slug', 'permadani-persia-klasik-medali-emas-navy')->first();
        $sajadah = Product::query()->where('slug', 'sajadah-imam-tebal-turki-kabah-cokelat-abu')->first();

        // 1. Storefront Reseller Order
        $order1 = Order::create([
            'invoice_number' => 'MK-20261129-001',
            'order_source' => 'storefront',
            'buyer_type' => 'reseller',
            'customer_name' => 'Toko Karpet Berkah (Reseller)',
            'customer_phone' => '081299887766',
            'customer_city' => 'Bandung, Jawa Barat',
            'subtotal' => 10224000,
            'addons_total' => 0,
            'discount_amount' => 0,
            'shipping_cost' => 0,
            'total_amount' => 10224000,
            'dp_amount' => 5000000,
            'status' => 'Dikonfirmasi WA',
            'payment_status' => 'DP',
            'notes' => 'Free Ongkir ke ekspedisi Bandung + bonus sajadah imam.',
            'issued_at' => Carbon::now('Asia/Jakarta')->subDay(),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $masjid?->id,
            'item_name' => $masjid?->name ?? 'Karpet Masjid Roll Turki Marun Polkadot & Border Emas',
            'size_mode' => 'standard',
            'dimension_label' => 'Roll 1,2 × 12 m (14,4 m²)',
            'width_m' => 1.2,
            'length_m' => 12.0,
            'area_sqm' => 14.4,
            'qty' => 2,
            'unit_price' => 355000,
            'addons_json' => [
                ['name' => 'Obras Keliling & Finishing Rapi', 'rate_label' => 'GRATIS (Promo Marhaba)', 'amount' => 0],
                ['name' => 'Bonus Sajadah Imam (Pesanan Karpet Masjid)', 'rate_label' => 'GRATIS', 'amount' => 0],
            ],
            'addons_amount' => 0,
            'line_total' => 10224000,
        ]);

        // 2. Storefront Office Order
        $order2 = Order::create([
            'invoice_number' => 'MK-20261129-002',
            'order_source' => 'storefront',
            'buyer_type' => 'retail',
            'customer_name' => 'PT Maju Bersama Nusantara',
            'customer_phone' => '081311223344',
            'customer_city' => 'Sudirman, Jakarta Pusat',
            'subtotal' => 3060000,
            'addons_total' => 0,
            'discount_amount' => 0,
            'shipping_cost' => 0,
            'total_amount' => 3060000,
            'dp_amount' => 0,
            'status' => 'Baru',
            'payment_status' => 'Belum Bayar',
            'notes' => 'Minta tim bawa sampel ke kantor jam 10.00 WIB.',
            'issued_at' => Carbon::now('Asia/Jakarta')->subHours(5),
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $kantor?->id,
            'item_name' => $kantor?->name ?? 'Karpet Kantor & Lounge Geometris Abu-Silver',
            'size_mode' => 'standard',
            'dimension_label' => '200 × 300 cm (6 m²)',
            'width_m' => 2.0,
            'length_m' => 3.0,
            'area_sqm' => 6.0,
            'qty' => 2,
            'unit_price' => 255000,
            'addons_json' => [
                ['name' => 'Jasa Setting, Ukur & Pasang Tim Marhaba', 'rate_label' => 'GRATIS (Area Layanan)', 'amount' => 0],
            ],
            'addons_amount' => 0,
            'line_total' => 3060000,
        ]);

        // 3. Nota Manual (Walk-in / WhatsApp Reseller Multi-Item Deal)
        $order3 = Order::create([
            'invoice_number' => 'MK-MNL-20261130-001',
            'order_source' => 'manual',
            'buyer_type' => 'reseller',
            'customer_name' => 'H. Ridwan (Reseller Al-Barkat Surabaya)',
            'customer_phone' => '081555667788',
            'customer_city' => 'Surabaya, Jawa Timur',
            'customer_address' => 'Jl. KH Mas Mansyur No. 112, Surabaya',
            'subtotal' => 6320000,
            'addons_total' => 0,
            'discount_amount' => 120000,
            'shipping_cost' => 0,
            'total_amount' => 6200000,
            'dp_amount' => 3000000,
            'status' => 'Diproses',
            'payment_status' => 'DP',
            'notes' => 'Nota Manual showroom Tanah Abang. Free Ongkir kargo ke Surabaya.',
            'issued_at' => Carbon::now('Asia/Jakarta')->subHour(),
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $persia?->id,
            'item_name' => $persia?->name ?? 'Permadani Persia Klasik Medali Emas-Navy (Impor)',
            'size_mode' => 'manual',
            'dimension_label' => '200 × 300 cm (6 m²)',
            'width_m' => 2.0,
            'length_m' => 3.0,
            'area_sqm' => 6.0,
            'qty' => 3,
            'unit_price' => 1590000,
            'addons_json' => [],
            'addons_amount' => 0,
            'line_total' => 4770000,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $sajadah?->id,
            'item_name' => $sajadah?->name ?? 'Sajadah Imam Tebal Turki Motif Ka\'bah (Cokelat & Abu)',
            'size_mode' => 'manual',
            'dimension_label' => '80 × 120 cm',
            'width_m' => 0.8,
            'length_m' => 1.2,
            'area_sqm' => 0.96,
            'qty' => 5,
            'unit_price' => 310000,
            'addons_json' => [],
            'addons_amount' => 0,
            'line_total' => 1550000,
        ]);
    }
}
