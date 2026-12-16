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

    public function test_admin_can_create_products_with_expanded_unit_types_and_orders_calculate_accurately(): void
    {
        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();
        $categoryId = Product::query()->firstOrFail()->category_id;

        $this->actingAs($admin)->post('/admin/produk', [
            'category_id' => $categoryId,
            'name' => 'Karpet Uji Invalid Unit',
            'sku' => 'MK-UNIT-INVALID',
            'unit_type' => 'karung_invalid',
            'price_retail' => 100000,
            'price_reseller' => 80000,
            'min_reseller_qty' => 2,
            'thickness' => '12 mm',
            'material' => 'Polypropylene',
            'origin' => 'Turki',
            'stock_status' => 'Tersedia',
            'description' => 'Produk uji validasi satuan.',
        ])->assertSessionHasErrors('unit_type');

        foreach ([
            ['sku' => 'MK-UNIT-MLARI', 'name' => 'Karpet Uji Meter Lari', 'unit_type' => 'meter_lari', 'retail' => 250000, 'reseller' => 200000],
            ['sku' => 'MK-UNIT-ROLL', 'name' => 'Karpet Uji Roll', 'unit_type' => 'roll', 'retail' => 2500000, 'reseller' => 2100000],
            ['sku' => 'MK-UNIT-KODI', 'name' => 'Sajadah Uji Kodi', 'unit_type' => 'kodi', 'retail' => 3000000, 'reseller' => 2600000],
        ] as $case) {
            $this->actingAs($admin)->post('/admin/produk', [
                'category_id' => $categoryId,
                'name' => $case['name'],
                'sku' => $case['sku'],
                'unit_type' => $case['unit_type'],
                'price_retail' => $case['retail'],
                'price_reseller' => $case['reseller'],
                'min_reseller_qty' => 2,
                'thickness' => '12 mm',
                'material' => 'Polypropylene',
                'origin' => 'Turki',
                'stock_status' => 'Tersedia',
                'description' => 'Produk uji satuan dropdown.',
            ])->assertRedirect(route('admin.products.index'));
        }

        $meterLari = Product::query()->where('sku', 'MK-UNIT-MLARI')->firstOrFail();
        $roll = Product::query()->where('sku', 'MK-UNIT-ROLL')->firstOrFail();
        $kodi = Product::query()->where('sku', 'MK-UNIT-KODI')->firstOrFail();

        // meter_lari custom length: 8.5 m * 200000 * 2 = 3400000
        $resMeterLari = $this->postJson('/pesanan', [
            'product_id' => $meterLari->id,
            'buyer_type' => 'reseller',
            'size_mode' => 'custom',
            'custom_width' => 1.2,
            'custom_length' => 8.5,
            'qty' => 2,
            'addon_ids' => [],
            'customer_name' => 'Pembeli Meter Lari',
        ]);
        $resMeterLari->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resMeterLari->json('invoice_number'),
            'total_amount' => 3400000,
        ]);

        // roll fixed price: 2100000 * 3 = 6300000
        $resRoll = $this->postJson('/pesanan', [
            'product_id' => $roll->id,
            'buyer_type' => 'reseller',
            'size_mode' => 'standard',
            'standard_index' => 0,
            'qty' => 3,
            'addon_ids' => [],
            'customer_name' => 'Pembeli Roll',
        ]);
        $resRoll->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resRoll->json('invoice_number'),
            'total_amount' => 6300000,
        ]);

        // kodi fixed price: 3000000 * 2 = 6000000
        $resKodi = $this->postJson('/pesanan', [
            'product_id' => $kodi->id,
            'buyer_type' => 'retail',
            'size_mode' => 'standard',
            'standard_index' => 0,
            'qty' => 2,
            'addon_ids' => [],
            'customer_name' => 'Pembeli Kodi',
        ]);
        $resKodi->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resKodi->json('invoice_number'),
            'total_amount' => 6000000,
        ]);
    }

    public function test_sub_meter_units_and_custom_cuts_under_half_meter_work_end_to_end(): void
    {
        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();
        $categoryId = Product::query()->firstOrFail()->category_id;

        foreach ([
            ['sku' => 'MK-SUB-HALF', 'name' => 'Karpet Uji 0,5 m', 'unit_type' => 'half_meter', 'retail' => 120000, 'reseller' => 95000],
            ['sku' => 'MK-SUB-QTR', 'name' => 'Karpet Uji 25 cm', 'unit_type' => 'quarter_meter', 'retail' => 65000, 'reseller' => 50000],
            ['sku' => 'MK-SUB-CM', 'name' => 'Karpet Uji cm', 'unit_type' => 'cm', 'retail' => 500, 'reseller' => 400],
        ] as $case) {
            $this->actingAs($admin)->post('/admin/produk', [
                'category_id' => $categoryId,
                'name' => $case['name'],
                'sku' => $case['sku'],
                'unit_type' => $case['unit_type'],
                'price_retail' => $case['retail'],
                'price_reseller' => $case['reseller'],
                'min_reseller_qty' => 2,
                'thickness' => '12 mm',
                'material' => 'Polypropylene',
                'origin' => 'Turki',
                'stock_status' => 'Tersedia',
                'description' => 'Produk uji satuan sub-meter.',
            ])->assertRedirect(route('admin.products.index'));
        }

        $halfMeter = Product::query()->where('sku', 'MK-SUB-HALF')->firstOrFail();
        $quarterMeter = Product::query()->where('sku', 'MK-SUB-QTR')->firstOrFail();
        $cmProduct = Product::query()->where('sku', 'MK-SUB-CM')->firstOrFail();

        // half_meter qty 3 => 3 * 120000 = 360000, Total 1,5 m (150 cm)
        $resHalf = $this->postJson('/pesanan', [
            'product_id' => $halfMeter->id,
            'buyer_type' => 'retail',
            'size_mode' => 'standard',
            'standard_index' => 0,
            'qty' => 3,
            'addon_ids' => [],
            'customer_name' => 'Pembeli 1.5 Meter',
        ]);
        $resHalf->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resHalf->json('invoice_number'),
            'total_amount' => 360000,
        ]);
        $this->assertStringContainsString('Total 1,5 m (150 cm)', (string) $resHalf->json('order.items.0.dimension_label'));

        // quarter_meter qty 1 => 65000, Total 0,25 m (25 cm)
        $resQuarter = $this->postJson('/pesanan', [
            'product_id' => $quarterMeter->id,
            'buyer_type' => 'retail',
            'size_mode' => 'standard',
            'standard_index' => 0,
            'qty' => 1,
            'addon_ids' => [],
            'customer_name' => 'Pembeli 25 cm',
        ]);
        $resQuarter->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resQuarter->json('invoice_number'),
            'total_amount' => 65000,
        ]);
        $this->assertStringContainsString('25 cm', (string) $resQuarter->json('order.items.0.dimension_label'));

        // cm qty 35 => 35 * 400 = 14000
        $resCm = $this->postJson('/pesanan', [
            'product_id' => $cmProduct->id,
            'buyer_type' => 'reseller',
            'size_mode' => 'standard',
            'standard_index' => 0,
            'qty' => 35,
            'addon_ids' => [],
            'customer_name' => 'Pembeli 35 cm',
        ]);
        $resCm->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resCm->json('invoice_number'),
            'total_amount' => 14000,
        ]);

        // Custom cut < 0.5 m on sqm product: 1.2 x 0.25 m = 0.30 m²
        $sqmProduct = Product::query()->where('unit_type', 'sqm')->firstOrFail();
        $resCustomSqm = $this->postJson('/pesanan', [
            'product_id' => $sqmProduct->id,
            'buyer_type' => 'retail',
            'size_mode' => 'custom',
            'custom_width' => 1.2,
            'custom_length' => 0.25,
            'qty' => 1,
            'addon_ids' => [],
            'customer_name' => 'Pembeli Potongan 25 cm sqm',
        ]);
        $resCustomSqm->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('orders', [
            'invoice_number' => $resCustomSqm->json('invoice_number'),
            'total_amount' => (int) round(0.30 * $sqmProduct->price_retail),
        ]);
    }

    public function test_admin_accepts_indonesian_formatted_rupiah_and_returns_indonesian_validation_errors(): void
    {
        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();
        $categoryId = Product::query()->firstOrFail()->category_id;

        // Indonesian formatted prices: 350.000, 280.000, Rp 1.500.000, 1.200.000,00
        $this->actingAs($admin)->post('/admin/produk', [
            'category_id' => $categoryId,
            'name' => 'Karpet Format Titik',
            'sku' => 'MK-FMT-001',
            'unit_type' => 'sqm',
            'price_retail' => '350.000',
            'price_reseller' => '280.000',
            'min_reseller_qty' => '3',
            'thickness' => '14 mm',
            'material' => 'Polypropylene',
            'origin' => 'Turki',
            'stock_status' => 'Tersedia',
            'description' => 'Produk uji format Rupiah titik.',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'MK-FMT-001',
            'price_retail' => 350000,
            'price_reseller' => 280000,
        ]);

        $this->actingAs($admin)->post('/admin/produk', [
            'category_id' => $categoryId,
            'name' => 'Karpet Format Rp dan Koma',
            'sku' => 'MK-FMT-002',
            'unit_type' => 'roll',
            'price_retail' => 'Rp 1.500.000',
            'price_reseller' => '1.200.000,00',
            'min_reseller_qty' => '2',
            'thickness' => '15 mm',
            'material' => 'Polypropylene',
            'origin' => 'Turki',
            'stock_status' => 'Tersedia',
            'description' => 'Produk uji format Rp dan koma.',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'sku' => 'MK-FMT-002',
            'price_retail' => 1500000,
            'price_reseller' => 1200000,
        ]);

        // Invalid values must fail with translated Indonesian messages (never raw validation.integer)
        foreach ([
            ['price_retail' => 'abc', 'price_reseller' => '250.000'],
            ['price_retail' => '350.5', 'price_reseller' => '250.000'],
            ['price_retail' => '350.00', 'price_reseller' => '250.000'],
        ] as $invalid) {
            $res = $this->actingAs($admin)->from('/admin/produk/create')->post('/admin/produk', [
                'category_id' => $categoryId,
                'name' => 'Karpet Invalid',
                'sku' => 'MK-FMT-ERR',
                'unit_type' => 'sqm',
                'price_retail' => $invalid['price_retail'],
                'price_reseller' => $invalid['price_reseller'],
                'min_reseller_qty' => 3,
                'thickness' => '14 mm',
                'material' => 'Polypropylene',
                'origin' => 'Turki',
                'stock_status' => 'Tersedia',
                'description' => 'Uji pesan error bahasa Indonesia.',
            ]);

            $res->assertSessionHasErrors('price_retail');
            $errorMsg = session('errors')->first('price_retail');
            $this->assertStringContainsString('Harga Ecer / Proyek', $errorMsg);
            $this->assertStringNotContainsString('validation.integer', $errorMsg);
        }

        // Manual nota with formatted Rupiah inputs
        $product = Product::query()->where('sku', 'MK-FMT-001')->firstOrFail();
        $this->actingAs($admin)->post('/admin/nota-manual', [
            'buyer_type' => 'reseller',
            'customer_name' => 'Reseller Format Titik',
            'customer_phone' => '08123456789',
            'customer_city' => 'Bandung',
            'discount_amount' => '100.000',
            'dp_amount' => '500.000',
            'status' => 'Dikonfirmasi WA',
            'payment_status' => 'DP',
            'items' => [
                [
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'dimension_label' => 'Roll 1,2 × 6 m',
                    'qty' => '2',
                    'unit_price' => '1.500.000',
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'order_source' => 'manual',
            'customer_name' => 'Reseller Format Titik',
            'subtotal' => 3000000,
            'discount_amount' => 100000,
            'total_amount' => 2900000,
            'dp_amount' => 500000,
        ]);
    }

    public function test_admin_can_create_and_edit_products_without_prices_and_storefront_shows_whatsapp_inquiry(): void
    {
        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();
        $categoryId = Product::query()->firstOrFail()->category_id;

        // 1. Create form renders optional price fields with "bisa dikosongkan" note and without required
        $createRes = $this->actingAs($admin)->get('/admin/produk/create');
        $createRes->assertStatus(200);
        $createRes->assertSee('name="price_retail"', false);
        $createRes->assertSee('name="price_reseller"', false);
        $createRes->assertSee('name="min_reseller_qty"', false);
        $createRes->assertSee('bisa dikosongkan');

        // 2. Creating a product with blank price fields succeeds and stores 0 (and min_reseller_qty = 3)
        $this->actingAs($admin)->post('/admin/produk', [
            'category_id' => $categoryId,
            'name' => 'Karpet Masjid Tanpa Harga',
            'sku' => 'MK-NOPRICE-001',
            'unit_type' => 'sqm',
            'price_retail' => '',
            'price_reseller' => '',
            'min_reseller_qty' => '',
            'thickness' => '15 mm',
            'material' => 'Polypropylene Turki',
            'origin' => 'Impor Turki',
            'stock_status' => 'Tersedia',
            'description' => 'Produk baru tanpa input harga dari admin.',
        ])->assertRedirect(route('admin.products.index'));

        $priceless = Product::query()->where('sku', 'MK-NOPRICE-001')->firstOrFail();
        $this->assertSame(0, $priceless->price_retail);
        $this->assertSame(0, $priceless->price_reseller);
        $this->assertSame(3, $priceless->min_reseller_qty);
        $this->assertFalse($priceless->hasPrice());

        // 3. Updating an existing priced product without price fields preserves its existing prices,
        //    while explicitly submitting blank price fields clears them to 0
        $priced = Product::query()->where('price_retail', '>', 0)->firstOrFail();
        $origRetail = $priced->price_retail;
        $origReseller = $priced->price_reseller;

        $this->actingAs($admin)->put('/admin/produk/'.$priced->slug, [
            'category_id' => $priced->category_id,
            'name' => $priced->name,
            'sku' => $priced->sku,
            'unit_type' => $priced->unit_type,
            'thickness' => $priced->thickness,
            'material' => $priced->material,
            'origin' => $priced->origin,
            'stock_status' => $priced->stock_status,
            'description' => $priced->description,
        ])->assertRedirect(route('admin.products.index'));

        $priced->refresh();
        $this->assertSame($origRetail, $priced->price_retail);
        $this->assertSame($origReseller, $priced->price_reseller);

        $clearedTarget = Product::query()->where('price_retail', '>', 0)->where('id', '!=', $priced->id)->firstOrFail();
        $this->actingAs($admin)->put('/admin/produk/'.$clearedTarget->slug, [
            'category_id' => $clearedTarget->category_id,
            'name' => $clearedTarget->name,
            'sku' => $clearedTarget->sku,
            'unit_type' => $clearedTarget->unit_type,
            'price_retail' => '',
            'price_reseller' => '',
            'min_reseller_qty' => '',
            'thickness' => $clearedTarget->thickness,
            'material' => $clearedTarget->material,
            'origin' => $clearedTarget->origin,
            'stock_status' => $clearedTarget->stock_status,
            'description' => $clearedTarget->description,
        ])->assertRedirect(route('admin.products.index'));

        $clearedTarget->refresh();
        $this->assertSame(0, $clearedTarget->price_retail);
        $this->assertSame(0, $clearedTarget->price_reseller);

        // 4. Storefront shows Hubungi Admin & Tanya Harga via WA for priceless product, while preserving priced product
        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Karpet Masjid Tanpa Harga');
        $homeRes->assertSee('Hubungi Admin');
        $homeRes->assertSee('Tanya Harga via WA');
        $homeRes->assertSee(Product::formatRupiah($origRetail));

        // 5. Product detail for priceless product shows Hubungi Admin & Tanya Harga without #calc-form
        $detailRes = $this->get('/produk/'.$priceless->slug);
        $detailRes->assertStatus(200);
        $detailRes->assertSee('Hubungi Admin');
        $detailRes->assertSee('Tanya Harga');
        $detailRes->assertDontSee('id="calc-form"', false);
    }

    public function test_catalogue_generator_and_luxury_bahasa_indonesia_magazine_view(): void
    {
        $this->get('/admin/katalog')->assertRedirect('/admin/login');

        $admin = User::query()->where('email', 'admin@karpetmarhaba.com')->firstOrFail();

        $genRes = $this->actingAs($admin)->get('/admin/katalog');
        $genRes->assertStatus(200);
        $genRes->assertSee('Generator Katalog Majalah');
        $genRes->assertSee('Atelier Obsidian');
        $genRes->assertSee('Buka Katalog Majalah');

        // Default magazine view: cover, Daftar Isi, all seeded product photos, Hubungi Admin, back cover
        $magRes = $this->get('/katalog/majalah');
        $magRes->assertStatus(200);
        $magRes->assertSee('Koleksi Karpet Eksklusif');
        $magRes->assertSee('Daftar Isi');
        $magRes->assertSee('Hubungi Admin');
        $magRes->assertSee('Tanya Harga via WA');
        $magRes->assertSee('FREE ONGKIR SELURUH INDONESIA');

        foreach (Product::query()->get() as $product) {
            $magRes->assertSee($product->image_path);
        }

        // Custom theme, layout, recipient, price_mode=both, and category filter
        $firstCategory = Product::query()->firstOrFail()->category;
        $customRes = $this->get('/katalog/majalah?'.http_build_query([
            'title' => 'Proposal Karpet Masjid Agung',
            'recipient' => 'DKM Masjid Agung Nusantara',
            'theme' => 'emerald',
            'layout' => 'showcase',
            'price_mode' => 'both',
            'categories' => [$firstCategory->id],
        ]));
        $customRes->assertStatus(200);
        $customRes->assertSee('Proposal Karpet Masjid Agung');
        $customRes->assertSee('DKM Masjid Agung Nusantara');
        $customRes->assertSee('data-theme="emerald"', false);
        $customRes->assertSee('Ecer:');
        $customRes->assertSee('Reseller:');
    }
}
