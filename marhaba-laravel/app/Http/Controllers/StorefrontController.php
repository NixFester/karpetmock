<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use App\Models\Category;
use App\Models\InstagramPost;
use App\Models\PortfolioItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allMap();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $products = Product::query()->with('category')->orderBy('sort_order')->get();
        $addons = Addon::query()->where('is_active', true)->orderBy('sort_order')->get();
        $instagramPosts = InstagramPost::query()->orderByDesc('posted_at')->take(8)->get();
        $portfolioItems = PortfolioItem::query()->orderBy('sort_order')->get();

        return view('storefront.index', compact(
            'settings',
            'categories',
            'products',
            'addons',
            'instagramPosts',
            'portfolioItems'
        ));
    }

    public function showProduct(Product $product): View
    {
        $settings = Setting::allMap();
        $product->load('category');
        $addons = Addon::query()->where('is_active', true)->orderBy('sort_order')->get();
        $relatedProducts = Product::query()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('storefront.product', compact(
            'settings',
            'product',
            'addons',
            'relatedProducts'
        ));
    }
}
