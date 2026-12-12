<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Services\PricingCalculatorService;
use App\Support\NumberInput;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ManualNotaController extends Controller
{
    public function create(): View
    {
        $settings = Setting::allMap();
        $products = Product::query()->with('category')->orderBy('sort_order')->get();
        $order = new Order([
            'buyer_type' => 'reseller',
            'status' => 'Dikonfirmasi WA',
            'payment_status' => 'Belum Bayar',
            'discount_amount' => 0,
            'dp_amount' => 0,
            'shipping_cost' => 0,
        ]);

        return view('admin.manual-nota.form', [
            'settings' => $settings,
            'products' => $products,
            'order' => $order,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, PricingCalculatorService $calculator): RedirectResponse
    {
        $validated = $this->validateNotaRequest($request);

        $order = DB::transaction(function () use ($validated, $calculator) {
            $invoiceNumber = $calculator->generateInvoiceNumber('MK-MNL');

            $order = new Order;
            $order->invoice_number = $invoiceNumber;
            $order->order_source = 'manual';
            $order->issued_at = Carbon::now('Asia/Jakarta');

            $this->persistOrderAndItems($order, $validated);

            return $order;
        });

        return redirect()
            ->route('nota.show', ['invoiceNumber' => $order->invoice_number])
            ->with('success', "Nota Manual {$order->invoice_number} berhasil dibuat & disimpan.");
    }

    public function edit(Order $order): View
    {
        $order->load('items');
        $settings = Setting::allMap();
        $products = Product::query()->with('category')->orderBy('sort_order')->get();

        return view('admin.manual-nota.form', [
            'settings' => $settings,
            'products' => $products,
            'order' => $order,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateNotaRequest($request);

        DB::transaction(function () use ($order, $validated) {
            $this->persistOrderAndItems($order, $validated);
        });

        return redirect()
            ->route('nota.show', ['invoiceNumber' => $order->invoice_number])
            ->with('success', "Nota Manual {$order->invoice_number} berhasil diperbarui.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNotaRequest(Request $request): array
    {
        $merged = [
            'discount_amount' => NumberInput::normalizeRupiah($request->input('discount_amount')),
            'dp_amount' => NumberInput::normalizeRupiah($request->input('dp_amount')),
        ];

        $items = $request->input('items');
        if (is_array($items)) {
            $merged['items'] = array_map(function ($row) {
                if (! is_array($row)) {
                    return $row;
                }

                $row['qty'] = NumberInput::normalizeRupiah($row['qty'] ?? null);
                $row['unit_price'] = NumberInput::normalizeRupiah($row['unit_price'] ?? null);

                return $row;
            }, $items);
        }

        $request->merge($merged);

        return $request->validate([
            'buyer_type' => ['required', 'in:retail,reseller'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'customer_city' => ['nullable', 'string', 'max:150'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'discount_amount' => ['nullable', 'integer', 'min:0'],
            'dp_amount' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:Baru,Dikonfirmasi WA,Diproses,Dikirim,Selesai,Batal'],
            'payment_status' => ['required', 'in:Belum Bayar,DP,Lunas'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
            'items.*.item_name' => ['required', 'string', 'max:200'],
            'items.*.dimension_label' => ['nullable', 'string', 'max:120'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function persistOrderAndItems(Order $order, array $validated): void
    {
        $subtotal = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $row) {
            $qty = (int) $row['qty'];
            $unitPrice = (int) $row['unit_price'];
            $lineTotal = $qty * $unitPrice;
            $subtotal += $lineTotal;

            $preparedItems[] = [
                'product_id' => ! empty($row['product_id']) ? (int) $row['product_id'] : null,
                'item_name' => trim((string) $row['item_name']),
                'size_mode' => 'manual',
                'dimension_label' => trim((string) ($row['dimension_label'] ?? '')) ?: 'Sesuai Kesepakatan',
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'addons_json' => [],
                'addons_amount' => 0,
                'line_total' => $lineTotal,
            ];
        }

        $discount = min($subtotal, max(0, (int) ($validated['discount_amount'] ?? 0)));
        $totalAmount = max(0, $subtotal - $discount);
        $dpAmount = min($totalAmount, max(0, (int) ($validated['dp_amount'] ?? 0)));

        $order->fill([
            'buyer_type' => $validated['buyer_type'],
            'customer_name' => trim((string) $validated['customer_name']),
            'customer_phone' => trim((string) ($validated['customer_phone'] ?? '')) ?: null,
            'customer_city' => trim((string) ($validated['customer_city'] ?? '')) ?: null,
            'customer_address' => trim((string) ($validated['customer_address'] ?? '')) ?: null,
            'subtotal' => $subtotal,
            'addons_total' => 0,
            'discount_amount' => $discount,
            'shipping_cost' => 0,
            'total_amount' => $totalAmount,
            'dp_amount' => $dpAmount,
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
        ]);
        $order->save();

        $order->items()->delete();
        foreach ($preparedItems as $itemData) {
            $order->items()->create($itemData);
        }
    }
}
