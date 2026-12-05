<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Services\PricingCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(Request $request, PricingCalculatorService $calculator): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'buyer_type' => ['required', 'in:retail,reseller'],
            'size_mode' => ['required', 'in:standard,custom'],
            'standard_index' => ['nullable', 'integer', 'min:0'],
            'custom_width' => ['nullable', 'numeric', 'min:0.05', 'max:50'],
            'custom_length' => ['nullable', 'numeric', 'min:0.05', 'max:200'],
            'qty' => ['required', 'integer', 'min:1', 'max:500'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['integer', 'exists:addons,id'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'customer_city' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);
        $calc = $calculator->calculateItem(
            $product,
            $validated['buyer_type'],
            $validated['size_mode'],
            $validated['standard_index'] ?? 0,
            isset($validated['custom_width']) ? (float) $validated['custom_width'] : null,
            isset($validated['custom_length']) ? (float) $validated['custom_length'] : null,
            (int) $validated['qty'],
            $validated['addon_ids'] ?? []
        );

        $order = DB::transaction(function () use ($validated, $product, $calc, $calculator) {
            $invoiceNumber = $calculator->generateInvoiceNumber('MK');

            $order = Order::create([
                'invoice_number' => $invoiceNumber,
                'order_source' => 'storefront',
                'buyer_type' => $calc['buyer_type'],
                'customer_name' => trim((string) ($validated['customer_name'] ?? '')) ?: 'Pembeli Toko Online',
                'customer_phone' => trim((string) ($validated['customer_phone'] ?? '')) ?: null,
                'customer_city' => trim((string) ($validated['customer_city'] ?? '')) ?: 'Pengiriman Free Ongkir Indonesia',
                'subtotal' => $calc['base_subtotal'],
                'addons_total' => $calc['addons_amount'],
                'discount_amount' => 0,
                'shipping_cost' => 0,
                'total_amount' => $calc['line_total'],
                'dp_amount' => 0,
                'status' => 'Baru',
                'payment_status' => 'Belum Bayar',
                'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
                'issued_at' => Carbon::now('Asia/Jakarta'),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'item_name' => $product->name,
                'size_mode' => $calc['size_mode'],
                'dimension_label' => $calc['dimension_label'],
                'width_m' => $calc['width_m'],
                'length_m' => $calc['length_m'],
                'area_sqm' => $calc['area_sqm'],
                'qty' => $calc['qty'],
                'unit_price' => $calc['unit_price'],
                'addons_json' => $calc['addons_json'],
                'addons_amount' => $calc['addons_amount'],
                'line_total' => $calc['line_total'],
            ]);

            return $order->load('items');
        });

        $notaUrl = route('nota.show', ['invoiceNumber' => $order->invoice_number]);
        $whatsappUrl = $order->buildWhatsappUrl();

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'invoice_number' => $order->invoice_number,
                'nota_url' => $notaUrl,
                'whatsapp_url' => $whatsappUrl,
                'order' => [
                    'invoice_number' => $order->invoice_number,
                    'buyer_type' => $order->buyer_type,
                    'customer_name' => $order->customer_name,
                    'customer_city' => $order->customer_city,
                    'issued_at' => $order->issued_at->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB',
                    'subtotal_formatted' => Product::formatRupiah($order->subtotal),
                    'addons_formatted' => Product::formatRupiah($order->addons_total),
                    'total_formatted' => Product::formatRupiah($order->total_amount),
                    'items' => $order->items->map(fn ($item) => [
                        'item_name' => $item->item_name,
                        'dimension_label' => $item->dimension_label,
                        'qty' => $item->qty,
                        'addons_json' => $item->addons_json,
                        'line_total_formatted' => Product::formatRupiah($item->line_total),
                    ]),
                ],
            ], 201);
        }

        return redirect()->to($notaUrl);
    }

    public function showNota(string $invoiceNumber): View
    {
        $order = Order::query()
            ->with('items.product')
            ->where('invoice_number', $invoiceNumber)
            ->firstOrFail();

        $settings = Setting::allMap();
        $whatsappUrl = $order->buildWhatsappUrl($settings['whatsapp_number'] ?? null);

        return view('nota.show', compact('order', 'settings', 'whatsappUrl'));
    }
}
