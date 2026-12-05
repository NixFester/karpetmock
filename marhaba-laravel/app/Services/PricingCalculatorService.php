<?php

namespace App\Services;

use App\Models\Addon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;

class PricingCalculatorService
{
    /**
     * Calculate exact itemized pricing server-side from DB rates.
     *
     * @param  array<int, int|string>  $addonIds
     * @return array<string, mixed>
     */
    public function calculateItem(
        Product $product,
        string $buyerType,
        string $sizeMode,
        ?int $standardIndex,
        ?float $customWidth,
        ?float $customLength,
        int $qty,
        array $addonIds = []
    ): array {
        $buyerType = $buyerType === 'reseller' ? 'reseller' : 'retail';
        $qty = max(1, min(500, $qty));
        $unitPrice = $product->activePrice($buyerType);

        $widthM = null;
        $lengthM = null;
        $areaSqm = null;
        $perimeterM = 0.0;
        $dimensionLabel = 'Standar';

        $sizes = is_array($product->standard_sizes_json) ? $product->standard_sizes_json : [];
        $calcMode = $product->calcMode();

        if ($calcMode === 'fixed') {
            $sizeMode = 'standard';
            $chosen = $sizes[$standardIndex ?? 0] ?? ($sizes[0] ?? null);
            $baseLabel = (string) ($chosen['label'] ?? ('Standar (1 '.$product->unitLabel().')'));
            $widthM = isset($chosen['width_m']) && $chosen['width_m'] !== null ? (float) $chosen['width_m'] : null;
            $lengthM = isset($chosen['length_m']) && $chosen['length_m'] !== null ? (float) $chosen['length_m'] : null;
            $stepM = $product->unitStepMeters();

            if ($stepM !== null) {
                $totalCutM = round($stepM * $qty, 2);
                $totalCutCm = (int) round($totalCutM * 100);
                $lengthM = $totalCutM;
                $totalCutText = str_replace('.', ',', (string) $totalCutM).' m ('.$totalCutCm.' cm)';
                $dimensionLabel = $baseLabel.' • Total '.$totalCutText;
            } else {
                $dimensionLabel = $baseLabel;
            }

            $areaSqm = ($widthM && $lengthM) ? round($widthM * $lengthM, 2) : null;
            $perimeterM = ($widthM && $lengthM) ? 2 * ($widthM + $lengthM) : 0.0;

            $baseSubtotal = (int) round($unitPrice * $qty);
        } elseif ($calcMode === 'length') {
            if ($sizeMode === 'custom') {
                $widthM = max(0.05, min(50.0, (float) ($customWidth ?? 1.2)));
                $lengthM = max(0.05, min(200.0, (float) ($customLength ?? 6.0)));
                $areaSqm = round($widthM * $lengthM, 2);
                $perimeterM = 2 * ($widthM + $lengthM);
                $lengthCm = (int) round($lengthM * 100);
                $lengthDesc = $lengthM < 1.0
                    ? sprintf('%d cm / %s m lari', $lengthCm, number_format($lengthM, 2, ',', '.'))
                    : sprintf('%s m lari', number_format($lengthM, 2, ',', '.'));
                $dimensionLabel = sprintf(
                    'Custom %s × %s m (%s)',
                    str_replace('.', ',', (string) $widthM),
                    str_replace('.', ',', (string) $lengthM),
                    $lengthDesc
                );
            } else {
                $sizeMode = 'standard';
                $chosen = $sizes[$standardIndex ?? 0] ?? ($sizes[0] ?? ['label' => 'Roll 1,2 × 6 m (6 m lari)', 'width_m' => 1.2, 'length_m' => 6.0]);
                $widthM = (float) ($chosen['width_m'] ?? 1.2);
                $lengthM = (float) ($chosen['length_m'] ?? 6.0);
                $areaSqm = round($widthM * $lengthM, 2);
                $perimeterM = 2 * ($widthM + $lengthM);
                $dimensionLabel = (string) ($chosen['label'] ?? ($widthM.' × '.$lengthM.' m ('.$lengthM.' m lari)'));
            }

            $baseSubtotal = (int) round($lengthM * $unitPrice * $qty);
        } else {
            if ($sizeMode === 'custom') {
                $widthM = max(0.05, min(50.0, (float) ($customWidth ?? 1.2)));
                $lengthM = max(0.05, min(200.0, (float) ($customLength ?? 6.0)));
                $exactArea = round($widthM * $lengthM, 4);
                $areaSqm = round($exactArea, 2);
                $perimeterM = 2 * ($widthM + $lengthM);
                $areaDisplay = $exactArea < 0.1
                    ? number_format($exactArea, 4, ',', '.')
                    : number_format($exactArea, 2, ',', '.');
                $dimensionLabel = sprintf(
                    'Custom %s × %s m (%s m²)',
                    str_replace('.', ',', (string) $widthM),
                    str_replace('.', ',', (string) $lengthM),
                    $areaDisplay
                );
                $baseSubtotal = (int) round($exactArea * $unitPrice * $qty);
            } else {
                $sizeMode = 'standard';
                $chosen = $sizes[$standardIndex ?? 0] ?? ($sizes[0] ?? ['label' => '1,2 × 6 m (7,2 m²)', 'width_m' => 1.2, 'length_m' => 6.0]);
                $widthM = (float) ($chosen['width_m'] ?? 1.2);
                $lengthM = (float) ($chosen['length_m'] ?? 6.0);
                $areaSqm = round($widthM * $lengthM, 2);
                $perimeterM = 2 * ($widthM + $lengthM);
                $dimensionLabel = (string) ($chosen['label'] ?? ($widthM.' × '.$lengthM.' m'));
                $baseSubtotal = (int) round($areaSqm * $unitPrice * $qty);
            }
        }

        $selectedAddons = Addon::query()
            ->where('is_active', true)
            ->whereIn('id', array_map('intval', $addonIds))
            ->orderBy('sort_order')
            ->get();

        $addonsBreakdown = [];
        $addonsTotal = 0;

        foreach ($selectedAddons as $addon) {
            $amount = 0;
            if (! $addon->is_free_promo && $addon->rate > 0) {
                if ($addon->pricing_type === 'perimeter') {
                    $amount = (int) round($perimeterM * $addon->rate * $qty);
                } elseif ($addon->pricing_type === 'area') {
                    $effectiveArea = $areaSqm ?? 1.0;
                    $amount = (int) round($effectiveArea * $addon->rate * $qty);
                } else {
                    $amount = (int) $addon->rate;
                }
            }

            $addonsTotal += $amount;
            $addonsBreakdown[] = [
                'id' => $addon->id,
                'name' => $addon->name,
                'rate_label' => $addon->rate_label,
                'is_free_promo' => $addon->is_free_promo,
                'amount' => $amount,
            ];
        }

        return [
            'buyer_type' => $buyerType,
            'size_mode' => $sizeMode,
            'dimension_label' => $dimensionLabel,
            'width_m' => $widthM,
            'length_m' => $lengthM,
            'area_sqm' => $areaSqm,
            'qty' => $qty,
            'unit_price' => $unitPrice,
            'base_subtotal' => $baseSubtotal,
            'addons_json' => $addonsBreakdown,
            'addons_amount' => $addonsTotal,
            'shipping_cost' => 0,
            'line_total' => $baseSubtotal + $addonsTotal,
        ];
    }

    /**
     * Generate a unique sequential daily invoice number (e.g. MK-20261130-001).
     */
    public function generateInvoiceNumber(string $prefix = 'MK'): string
    {
        $datePart = Carbon::now('Asia/Jakarta')->format('Ymd');
        $base = "{$prefix}-{$datePart}-";

        $latest = Order::query()
            ->where('invoice_number', 'like', $base.'%')
            ->orderByDesc('id')
            ->value('invoice_number');

        $nextNum = 1;
        if ($latest) {
            $tail = (int) substr($latest, strlen($base));
            $nextNum = max(1, $tail + 1);
        }

        return $base.str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
    }
}
