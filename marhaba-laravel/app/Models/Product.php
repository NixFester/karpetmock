<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const UNIT_TYPES = [
        'sqm' => [
            'label' => 'm²',
            'option' => 'Per Meter Persegi (/ m²)',
            'calc_mode' => 'area',
        ],
        'meter_lari' => [
            'label' => 'm lari',
            'option' => 'Per Meter Lari (/ m lari)',
            'calc_mode' => 'length',
        ],
        'half_meter' => [
            'label' => '0,5 m',
            'option' => 'Per Setengah Meter — 50 cm (/ 0,5 m)',
            'calc_mode' => 'fixed',
            'unit_step_m' => 0.5,
        ],
        'quarter_meter' => [
            'label' => '25 cm',
            'option' => 'Per Seperempat Meter — 25 cm (/ 25 cm)',
            'calc_mode' => 'fixed',
            'unit_step_m' => 0.25,
        ],
        'ten_cm' => [
            'label' => '10 cm',
            'option' => 'Per 10 cm (/ 10 cm)',
            'calc_mode' => 'fixed',
            'unit_step_m' => 0.1,
        ],
        'cm' => [
            'label' => 'cm',
            'option' => 'Per Sentimeter (/ cm)',
            'calc_mode' => 'fixed',
            'unit_step_m' => 0.01,
        ],
        'roll' => [
            'label' => 'roll',
            'option' => 'Per Roll (/ roll)',
            'calc_mode' => 'fixed',
        ],
        'saf' => [
            'label' => 'saf',
            'option' => 'Per Saf / Shaf (/ saf)',
            'calc_mode' => 'fixed',
        ],
        'pcs' => [
            'label' => 'pcs',
            'option' => 'Per Lembar / Helai (/ pcs)',
            'calc_mode' => 'fixed',
        ],
        'lembar' => [
            'label' => 'lembar',
            'option' => 'Per Lembar (/ lembar)',
            'calc_mode' => 'fixed',
        ],
        'box' => [
            'label' => 'box',
            'option' => 'Per Box / Dus (/ box)',
            'calc_mode' => 'fixed',
        ],
        'tile' => [
            'label' => 'tile',
            'option' => 'Per Keping / Tile (/ tile)',
            'calc_mode' => 'fixed',
        ],
        'lusin' => [
            'label' => 'lusin',
            'option' => 'Per Lusin — 12 pcs (/ lusin)',
            'calc_mode' => 'fixed',
        ],
        'kodi' => [
            'label' => 'kodi',
            'option' => 'Per Kodi — 20 pcs (/ kodi)',
            'calc_mode' => 'fixed',
        ],
        'bal' => [
            'label' => 'bal',
            'option' => 'Per Bal / Karung (/ bal)',
            'calc_mode' => 'fixed',
        ],
        'paket' => [
            'label' => 'paket',
            'option' => 'Per Paket (/ paket)',
            'calc_mode' => 'fixed',
        ],
        'set' => [
            'label' => 'set',
            'option' => 'Per Set (/ set)',
            'calc_mode' => 'fixed',
        ],
    ];

    protected $fillable = [
        'category_id',
        'slug',
        'sku',
        'name',
        'badge',
        'image_path',
        'unit_type',
        'price_retail',
        'price_reseller',
        'min_reseller_qty',
        'thickness',
        'material',
        'origin',
        'stock_status',
        'description',
        'standard_sizes_json',
        'advisor_tags_json',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price_retail' => 'integer',
        'price_reseller' => 'integer',
        'min_reseller_qty' => 'integer',
        'standard_sizes_json' => 'array',
        'advisor_tags_json' => 'array',
        'is_featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function activePrice(string $buyerType = 'retail'): int
    {
        return $buyerType === 'reseller' ? $this->price_reseller : $this->price_retail;
    }

    public function hasPrice(): bool
    {
        return (int) $this->price_retail > 0 || (int) $this->price_reseller > 0;
    }

    public function buildWhatsappInquiryUrl(?string $whatsappNumber = null): string
    {
        $waNumber = preg_replace('/\D+/', '', $whatsappNumber ?: Setting::getValue('whatsapp_number', '6281380794779'));
        if ($waNumber === '') {
            $waNumber = '6281380794779';
        }

        $lines = [
            'Halo Admin *Marhaba Karpet* (Binaan Al-Barkat),',
            'Saya ingin tanya harga & ketersediaan produk berikut:',
            "- Produk: *{$this->name}* (SKU: {$this->sku})",
            "- Spesifikasi: {$this->thickness} • {$this->material}",
            '',
            'Mohon info harga ecer / reseller serta program Free Ongkir ke lokasi saya.',
        ];

        return "https://wa.me/{$waNumber}?text=".rawurlencode(implode("\n", $lines));
    }

    public static function unitTypes(): array
    {
        return self::UNIT_TYPES;
    }

    /**
     * @return array<int, string>
     */
    public static function unitKeys(): array
    {
        return array_keys(self::UNIT_TYPES);
    }

    /**
     * @return array<string, string>
     */
    public static function unitSelectOptions(): array
    {
        $options = [];
        foreach (self::UNIT_TYPES as $key => $meta) {
            $options[$key] = $meta['option'];
        }

        return $options;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function defaultSizesForUnit(string $unitType): array
    {
        return match ($unitType) {
            'meter_lari' => [
                ['label' => 'Roll 1,2 × 6 m (6 m lari)', 'width_m' => 1.2, 'length_m' => 6.0],
                ['label' => 'Roll 1,2 × 12 m (12 m lari)', 'width_m' => 1.2, 'length_m' => 12.0],
            ],
            'half_meter' => [
                ['label' => 'Potongan 0,5 m / 50 cm (Qty 2 = 1 m)', 'width_m' => 1.2, 'length_m' => 0.5],
            ],
            'quarter_meter' => [
                ['label' => 'Potongan 0,25 m / 25 cm (Qty 4 = 1 m)', 'width_m' => 1.2, 'length_m' => 0.25],
            ],
            'ten_cm' => [
                ['label' => 'Potongan 10 cm / 0,1 m (Qty 10 = 1 m)', 'width_m' => 1.2, 'length_m' => 0.1],
            ],
            'cm' => [
                ['label' => 'Potongan 1 cm (Qty 50 = 0,5 m)', 'width_m' => 1.2, 'length_m' => 0.01],
            ],
            'roll' => [
                ['label' => 'Roll 1,2 × 6 m', 'width_m' => 1.2, 'length_m' => 6.0],
                ['label' => 'Roll 1,2 × 12 m', 'width_m' => 1.2, 'length_m' => 12.0],
            ],
            'saf' => [
                ['label' => '1 Saf Standar (1,2 × 6 m)', 'width_m' => 1.2, 'length_m' => 6.0],
            ],
            'pcs' => [
                ['label' => 'Ukuran Standar (1 Helai)', 'width_m' => 0.8, 'length_m' => 1.2],
            ],
            'lembar' => [
                ['label' => 'Ukuran Standar (1 Lembar)', 'width_m' => 1.6, 'length_m' => 2.3],
            ],
            'box' => [
                ['label' => '1 Box / Dus (Isi 20 Tile 50×50 cm • 5 m²)', 'width_m' => 2.0, 'length_m' => 2.5],
            ],
            'tile' => [
                ['label' => '1 Keping / Tile (50 × 50 cm)', 'width_m' => 0.5, 'length_m' => 0.5],
            ],
            'lusin' => [
                ['label' => '1 Lusin (12 pcs)', 'width_m' => null, 'length_m' => null],
            ],
            'kodi' => [
                ['label' => '1 Kodi (20 pcs)', 'width_m' => null, 'length_m' => null],
            ],
            'bal' => [
                ['label' => '1 Bal Grosir', 'width_m' => null, 'length_m' => null],
            ],
            'paket' => [
                ['label' => '1 Paket Standar', 'width_m' => null, 'length_m' => null],
            ],
            'set' => [
                ['label' => '1 Set Standar', 'width_m' => null, 'length_m' => null],
            ],
            default => [
                ['label' => '160 × 230 cm (3,68 m²)', 'width_m' => 1.6, 'length_m' => 2.3],
                ['label' => '200 × 300 cm (6 m²)', 'width_m' => 2.0, 'length_m' => 3.0],
            ],
        };
    }

    public function unitLabel(): string
    {
        return self::UNIT_TYPES[$this->unit_type]['label'] ?? 'm²';
    }

    public function calcMode(): string
    {
        return self::UNIT_TYPES[$this->unit_type]['calc_mode'] ?? 'area';
    }

    public function unitStepMeters(): ?float
    {
        return isset(self::UNIT_TYPES[$this->unit_type]['unit_step_m'])
            ? (float) self::UNIT_TYPES[$this->unit_type]['unit_step_m']
            : null;
    }

    public static function formatRupiah(int|float $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}
