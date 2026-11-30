<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $settings = Setting::allMap();

        $query = Order::query()->with('items')->orderByDesc('issued_at')->orderByDesc('id');

        if ($request->filled('source') && in_array($request->string('source')->toString(), ['storefront', 'manual'], true)) {
            $query->where('order_source', $request->string('source')->toString());
        }

        if ($request->filled('buyer_type') && in_array($request->string('buyer_type')->toString(), ['retail', 'reseller'], true)) {
            $query->where('buyer_type', $request->string('buyer_type')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim()->toString().'%';
            $query->where(function ($sub) use ($term) {
                $sub->where('invoice_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_city', 'like', $term);
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('settings', 'orders'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Baru,Dikonfirmasi WA,Diproses,Dikirim,Selesai,Batal'],
            'payment_status' => ['required', 'in:Belum Bayar,DP,Lunas'],
        ]);

        $order->update($validated);

        return back()->with('success', "Status nota {$order->invoice_number} berhasil diperbarui.");
    }

    public function destroy(Order $order): RedirectResponse
    {
        $invoice = $order->invoice_number;
        $order->delete();

        return back()->with('success', "Nota {$invoice} telah dihapus.");
    }
}
