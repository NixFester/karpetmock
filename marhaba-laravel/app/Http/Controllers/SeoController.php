<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Allow: /',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $products = Product::query()->orderBy('sort_order')->get();

        $xml = view('seo.sitemap', [
            'products' => $products,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
