<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function generator(): View
    {
        $settings = Setting::allMap();
        $categories = Category::query()
            ->where('is_active', true)
            ->with(['products' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])
            ->orderBy('sort_order')
            ->get();

        $allProductsCount = $categories->sum(fn (Category $cat) => $cat->products->count());
        $defaultEdition = 'Edisi '.$this->indonesianMonthYear();

        return view('admin.catalogue.generator', compact(
            'settings',
            'categories',
            'allProductsCount',
            'defaultEdition'
        ));
    }

    public function magazine(Request $request): View
    {
        $settings = Setting::allMap();
        $defaultEdition = 'Edisi '.$this->indonesianMonthYear();

        $priceMode = $request->string('price_mode')->toString();
        if (! in_array($priceMode, ['none', 'retail', 'reseller', 'both'], true)) {
            $priceMode = 'none';
        }

        $theme = $request->string('theme')->toString();
        if (! in_array($theme, ['obsidian', 'ivory', 'emerald'], true)) {
            $theme = 'obsidian';
        }

        $layout = $request->string('layout')->toString();
        if (! in_array($layout, ['editorial', 'grid', 'showcase'], true)) {
            $layout = 'editorial';
        }

        $title = trim($request->string('title')->toString());
        $title = $title !== '' ? Str::limit($title, 120, '') : 'Koleksi Karpet Eksklusif';

        $subtitle = trim($request->string('subtitle')->toString());
        $subtitle = $subtitle !== ''
            ? Str::limit($subtitle, 220, '')
            : 'Kurasi Karpet Masjid, Kantor & Permadani Impor Turki & Persia';

        $edition = trim($request->string('edition')->toString());
        $edition = $edition !== '' ? Str::limit($edition, 60, '') : $defaultEdition;

        $recipient = trim($request->string('recipient')->toString());
        $recipient = $recipient !== '' ? Str::limit($recipient, 120, '') : null;

        $introNote = trim($request->string('intro_note')->toString());
        $introNote = $introNote !== '' ? Str::limit($introNote, 600, '') : null;

        $inStockOnly = $this->parseBool($request->input('in_stock_only'), false);
        $showCover = $this->parseBool($request->input('show_cover'), true);
        $showToc = $this->parseBool($request->input('show_toc'), true);
        $showBackCover = $this->parseBool($request->input('show_back_cover'), true);
        $autoprint = $this->parseBool($request->input('autoprint'), false);

        $categoryIds = $this->parseIdList($request->input('categories'));
        $productIds = $this->parseIdList($request->input('products'));

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('id');

        $query = Product::query()
            ->with('category')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->where('categories.is_active', true)
            ->select('products.*')
            ->orderBy('categories.sort_order')
            ->orderBy('products.sort_order')
            ->orderBy('products.id');

        if ($productIds !== []) {
            $query->whereIn('products.id', $productIds);
        } elseif ($categoryIds !== []) {
            $query->whereIn('products.category_id', $categoryIds);
        }

        if ($inStockOnly) {
            $query->where('products.stock_status', '!=', 'Habis');
        }

        $products = $query->get();

        $coverProducts = $products
            ->sortBy([
                fn (Product $a, Product $b) => ($b->is_featured ? 1 : 0) <=> ($a->is_featured ? 1 : 0),
                fn (Product $a, Product $b) => $a->sort_order <=> $b->sort_order,
                fn (Product $a, Product $b) => $a->id <=> $b->id,
            ])
            ->take(3)
            ->values();

        [$pages, $tocEntries] = $this->buildMagazinePages(
            $products,
            $categories,
            $layout,
            $showCover,
            $showToc,
            $showBackCover
        );

        $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '6281380794779') ?: '6281380794779';
        $waDisplay = $settings['whatsapp_display'] ?? '0813 8079 4779';

        $config = [
            'title' => $title,
            'subtitle' => $subtitle,
            'edition' => $edition,
            'recipient' => $recipient,
            'intro_note' => $introNote,
            'price_mode' => $priceMode,
            'theme' => $theme,
            'layout' => $layout,
            'in_stock_only' => $inStockOnly,
            'show_cover' => $showCover,
            'show_toc' => $showToc,
            'show_back_cover' => $showBackCover,
            'autoprint' => $autoprint,
        ];

        $totalPages = count($pages);
        $totalProducts = $products->count();

        return view('catalogue.magazine', compact(
            'settings',
            'config',
            'coverProducts',
            'tocEntries',
            'pages',
            'totalPages',
            'totalProducts',
            'waNumber',
            'waDisplay'
        ));
    }

    /**
     * Deterministically paginate category sections into A4 magazine sheets so no card splits across pages.
     *
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, Category>  $categories
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, array<string, mixed>>}
     */
    private function buildMagazinePages(
        Collection $products,
        Collection $categories,
        string $layout,
        bool $showCover,
        bool $showToc,
        bool $showBackCover
    ): array {
        $pages = [];
        $tocEntries = [];
        $pageNumber = 1;

        if ($showCover) {
            $pages[] = [
                'type' => 'cover',
                'page_number' => $pageNumber++,
            ];
        }

        $tocPageIndex = null;
        $tocPageNumber = null;
        if ($showToc) {
            $tocPageIndex = count($pages);
            $tocPageNumber = $pageNumber++;
            $pages[] = null;
        }

        $grouped = $products->groupBy('category_id');
        $chapterNum = 0;

        foreach ($categories as $category) {
            /** @var Collection<int, Product>|null $catProducts */
            $catProducts = $grouped->get($category->id);
            if (! $catProducts || $catProducts->isEmpty()) {
                continue;
            }

            $chapterNum++;
            $chapterLabel = str_pad((string) $chapterNum, 2, '0', STR_PAD_LEFT);
            $tocEntries[] = [
                'chapter' => $chapterLabel,
                'name' => $category->name,
                'description' => $category->description,
                'count' => $catProducts->count(),
                'page' => $pageNumber,
            ];

            $chunks = $this->chunkProductsForLayout($catProducts->values(), $layout);
            foreach ($chunks as $chunkIndex => $chunk) {
                $pages[] = [
                    'type' => 'category_page',
                    'is_opener' => $chunkIndex === 0,
                    'chapter' => $chapterLabel,
                    'category' => $category,
                    'items' => $chunk,
                    'page_number' => $pageNumber++,
                ];
            }
        }

        if ($chapterNum === 0) {
            $pages[] = [
                'type' => 'empty',
                'page_number' => $pageNumber++,
            ];
        }

        if ($showBackCover) {
            $pages[] = [
                'type' => 'back_cover',
                'page_number' => $pageNumber++,
            ];
        }

        if ($tocPageIndex !== null) {
            $pages[$tocPageIndex] = [
                'type' => 'toc',
                'page_number' => $tocPageNumber,
            ];
        }

        return [$pages, $tocEntries];
    }

    /**
     * @param  Collection<int, Product>  $items
     * @return array<int, Collection<int, Product>>
     */
    private function chunkProductsForLayout(Collection $items, string $layout): array
    {
        if ($layout === 'grid') {
            return $items->chunk(4)->all();
        }

        if ($layout === 'showcase') {
            return $items->chunk(2)->all();
        }

        // Editorial: page 1 has 1 spotlight + 2 companion cards (3 items); continuation pages have 2x2 grid (4 items).
        $chunks = [];
        $chunks[] = $items->slice(0, 3)->values();
        $remaining = $items->slice(3)->values();
        if ($remaining->isNotEmpty()) {
            foreach ($remaining->chunk(4) as $chunk) {
                $chunks[] = $chunk->values();
            }
        }

        return $chunks;
    }

    private function indonesianMonthYear(): string
    {
        $now = Carbon::now('Asia/Jakarta');
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $monthName = $months[(int) $now->format('n')] ?? $now->format('F');

        return $monthName.' '.$now->format('Y');
    }

    /**
     * @return array<int, int>
     */
    private function parseIdList(mixed $input): array
    {
        if (is_string($input)) {
            $input = array_filter(explode(',', $input), fn ($v) => trim($v) !== '');
        }

        if (! is_array($input)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $input), fn ($id) => $id > 0)));
    }

    private function parseBool(mixed $value, bool $default): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        if (is_bool($value)) {
            return $value;
        }

        $normalized = strtolower(trim((string) $value));
        if (in_array($normalized, ['0', 'false', 'off', 'no'], true)) {
            return false;
        }
        if (in_array($normalized, ['1', 'true', 'on', 'yes'], true)) {
            return true;
        }

        return $default;
    }
}
