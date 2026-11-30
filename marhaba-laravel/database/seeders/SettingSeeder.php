<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setMany([
            'store_name' => 'Marhaba Karpet',
            'store_tagline' => 'Binaan Al-Barkat • Khusus Reseller & Distributor Karpet Masjid, Kantor, Permadani',
            'store_profile' => 'Kami binaan Al-Barkat yang berfokus melayani reseller (jual lagi) serta penyediaan karpet berkualitas tinggi untuk masjid, kantor, hotel, dan hunian. Stok impor asli Turki & Persia langsung dari showroom pusat Tanah Abang.',
            'domain_primary' => 'karpetmarhaba.com',
            'domain_secondary' => 'karpetmarhaba.id',
            'whatsapp_number' => '6281380794779',
            'whatsapp_display' => '0813 8079 4779',
            'email' => 'marhabacarpetcenter@gmail.com',
            'instagram_handle' => '@tanahabangkarpets',
            'instagram_url' => 'https://www.instagram.com/tanahabangkarpets/',
            'instagram_followers' => '14.400+',
            'branch_policy' => 'Hanya 1 Showroom Pusat (Tidak Buka Cabang Lain)',
            'address' => 'Jl. K.H. Mas Mansyur No.24, RT.6/RW.7, Kb. Kacang, Kec. Tanah Abang, Kota Jakarta Pusat, DKI Jakarta 10240',
            'operating_hours' => '06.00 – 20.00 WIB (Buka Setiap Hari)',
            'shipping_policy' => 'Free Ongkir Seluruh Indonesia',
            'gmaps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4725.778350956756!2d106.81236481130722!3d-6.1902571606241175!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f69db33cd71f%3A0xbd1c7483259cd612!2sMarhaba%20Karpet!5e1!3m2!1sen!2sid!4v1795999466645!5m2!1sen!2sid',
        ]);
    }
}
