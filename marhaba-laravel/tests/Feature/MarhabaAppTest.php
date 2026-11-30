<?php

namespace Tests\Feature;

use App\Models\PortfolioItem;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarhabaAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_storefront_displays_all_marhaba_karpet_requirements(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Marhaba Karpet');
        $response->assertSee('Al-Barkat');
        $response->assertSee('Reseller');
        $response->assertSee('images/logo.jpg');
        $response->assertSee('karpetmarhaba.com');
        $response->assertSee('karpetmarhaba.id');
        $response->assertSee('0813 8079 4779');
        $response->assertSee('https://www.instagram.com/tanahabangkarpets/');
        $response->assertSee('Hanya 1 Showroom Pusat');
        $response->assertSee('06.00 – 20.00 WIB');
        $response->assertSee('Free Ongkir Seluruh Indonesia');
        $response->assertSee('https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4725.778350956756!2d106.81236481130722!3d-6.1902571606241175', false);
        $response->assertSee('Selengkapnya');
        $response->assertDontSee('images/catalog/');
        $response->assertDontSee('Carpet Tile');
        $response->assertDontSee('Al-Madinah');
        $response->assertDontSee('Admin & Nota');
        $response->assertDontSee('Login Panel Admin');
        $response->assertDontSee('Buka Form Nota Manual');
        $response->assertDontSee('/admin/login');

        $this->assertTrue(Product::query()->where('image_path', 'not like', 'images/ig/%')->doesntExist());
        $this->assertTrue(PortfolioItem::query()->where('image_path', 'not like', 'images/ig/%')->doesntExist());
    }

    public function test_product_detail_and_seo_routes_work(): void
    {
        $product = Product::query()->firstOrFail();

        $this->get('/produk/'.$product->slug)
            ->assertStatus(200)
            ->assertSee($product->name);

        $this->get('/robots.txt')
            ->assertStatus(200)
            ->assertSee('Sitemap:');

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertSee($product->slug);
    }

    public function test_storefront_fixed_price_order_calculates_reseller_price_and_free_shipping(): void
    {
        $product = Product::query()->where('unit_type', 'sqm')->firstOrFail();

        $response = $this->postJson('/pesanan', [
            'product_id' => $product->id,
            'buyer_type' => 'reseller',
            'size_mode' => 'custom',
            'custom_width' => 2.0,
            'custom_length' => 5.0,
            'qty' => 2,
            'addon_ids' => [],
            'customer_name' => 'Reseller Uji Coba',
            'customer_city' => 'Surabaya',
        ]);

        $response->assertStatus(201)->assertJson(['ok' => true]);
        $invoiceNumber = $response->json('invoice_number');

        $expectedTotal = (int) round(10.0 * $product->price_reseller * 2);

        $this->assertDatabaseHas('orders', [
            'invoice_number' => $invoiceNumber,
            'buyer_type' => 'reseller',
            'shipping_cost' => 0,
            'total_amount' => $expectedTotal,
        ]);

        $this->get('/nota/'.$invoiceNumber)
            ->assertStatus(200)
            ->assertSee($invoiceNumber)
            ->assertSee('Reseller Uji Coba')
            ->assertSee('Rp 0 (GRATIS)');
    }

    public function test_admin_auth_and_manual_nota_creation_and_product_crud(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();
        $product = Product::query()->firstOrFail();

        $notaResponse = $this->actingAs($admin)->post('/admin/nota-manual', [
            'buyer_type' => 'reseller',
            'customer_name' => 'Toko Mitra Semarang',
            'customer_phone' => '081380794779',
            'customer_city' => 'Semarang',
            'discount_amount' => 100000,
            'dp_amount' => 1000000,
            'status' => 'Diproses',
            'payment_status' => 'DP',
            'notes' => 'Nota Manual test',
            'items' => [
                [
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'dimension_label' => 'Roll 1,2 × 12 m',
                    'qty' => 2,
                    'unit_price' => 1500000,
                ],
                [
                    'product_id' => null,
                    'item_name' => 'Obras & Packing Khusus Reseller',
                    'dimension_label' => 'Paket',
                    'qty' => 1,
                    'unit_price' => 0,
                ],
            ],
        ]);

        $notaResponse->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'order_source' => 'manual',
            'customer_name' => 'Toko Mitra Semarang',
            'subtotal' => 3000000,
            'discount_amount' => 100000,
            'shipping_cost' => 0,
            'total_amount' => 2900000,
            'dp_amount' => 1000000,
        ]);

        $this->actingAs($admin)->post('/admin/produk', [
            'category_id' => $product->category_id,
            'name' => 'Karpet Masjid Uji Baru',
            'sku' => 'MK-TEST-999',
            'badge' => 'Baru',
            'unit_type' => 'sqm',
            'price_retail' => 450000,
            'price_reseller' => 360000,
            'min_reseller_qty' => 3,
            'thickness' => '15 mm',
            'material' => 'Polypropylene Turki',
            'origin' => 'Impor Turki',
            'stock_status' => 'Tersedia',
            'description' => 'Produk uji CRUD admin.',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'MK-TEST-999',
            'price_reseller' => 360000,
        ]);
    }
}
