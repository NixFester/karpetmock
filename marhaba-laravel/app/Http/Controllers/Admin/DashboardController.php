<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allMap();
        $stats = [
            'total_orders' => Order::query()->count(),
            'new_orders' => Order::query()->where('status', 'Baru')->count(),
            'manual_notas' => Order::query()->where('order_source', 'manual')->count(),
            'reseller_orders' => Order::query()->where('buyer_type', 'reseller')->count(),
            'total_revenue' => (int) Order::query()->sum('total_amount'),
            'active_products' => Product::query()->where('stock_status', '!=', 'Habis')->count(),
        ];

        $recentOrders = Order::query()
            ->with('items')
            ->orderByDesc('issued_at')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('settings', 'stats', 'recentOrders'));
    }
}
