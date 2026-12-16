<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Support\NumberInput;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allMap();
        $products = Product::query()->with('category')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.products.index', compact('settings', 'products'));
    }

    public function create(): View
    {
        $settings = Setting::allMap();
        $categories = Category::query()->orderBy('sort_order')->get();
        $product = new Product([
            'unit_type' => 'sqm',
            'min_reseller_qty' => 3,
            'stock_status' => 'Tersedia',
            'sort_order' => (int) Product::query()->max('sort_order') + 1,
        ]);

        return view('admin.products.form', [
            'settings' => $settings,
            'categories' => $categories,
            'product' => $product,
            'unitOptions' => Product::unitSelectOptions(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $data = $this->prepareData($request, $validated);

        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Produk \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        $settings = Setting::allMap();
        $categories = Category::query()->orderBy('sort_order')->get();

        return view('admin.products.form', [
            'settings' => $settings,
            'categories' => $categories,
            'product' => $product,
            'unitOptions' => Product::unitSelectOptions(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $data = $this->prepareData($request, $validated, $product);

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        $request->merge([
            'price_retail' => NumberInput::normalizeRupiah($request->input('price_retail')),
            'price_reseller' => NumberInput::normalizeRupiah($request->input('price_reseller')),
            'min_reseller_qty' => NumberInput::normalizeRupiah($request->input('min_reseller_qty')),
            'sort_order' => NumberInput::normalizeRupiah($request->input('sort_order')),
        ]);

        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'badge' => ['nullable', 'string', 'max:80'],
            'unit_type' => ['required', Rule::in(Product::unitKeys())],
            'price_retail' => ['nullable', 'integer', 'min:0'],
            'price_reseller' => ['nullable', 'integer', 'min:0'],
            'min_reseller_qty' => ['nullable', 'integer', 'min:1'],
            'thickness' => ['required', 'string', 'max:80'],
            'material' => ['required', 'string', 'max:120'],
            'origin' => ['required', 'string', 'max:120'],
            'stock_status' => ['required', 'in:Tersedia,Pre-Order,Habis'],
            'description' => ['required', 'string', 'max:2000'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareData(Request $request, array $validated, ?Product $existing = null): array
    {
        $slugBase = Str::slug($validated['name']);
        $slug = $existing ? $existing->slug : $slugBase;

        if (! $existing && Product::query()->where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.Str::lower(Str::random(4));
        }

        $imagePath = ! empty($validated['image_path'])
            ? $validated['image_path']
            : ($existing?->image_path ?? 'images/ig/DRgl__akpe0_1.jpg');

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = $slug.'-'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/uploads'), $filename);
            $imagePath = 'images/uploads/'.$filename;
        }

        $defaultSizes = Product::defaultSizesForUnit($validated['unit_type']);
        $dimensionCompatibleUnits = ['sqm', 'meter_lari', 'roll', 'saf'];

        if (! $existing || empty($existing->standard_sizes_json)) {
            $standardSizes = $defaultSizes;
        } elseif ($existing->unit_type !== $validated['unit_type']) {
            $bothDimensionCompatible = in_array($existing->unit_type, $dimensionCompatibleUnits, true)
                && in_array($validated['unit_type'], $dimensionCompatibleUnits, true);
            $standardSizes = $bothDimensionCompatible ? $existing->standard_sizes_json : $defaultSizes;
        } else {
            $standardSizes = $existing->standard_sizes_json;
        }

        return [
            'category_id' => (int) $validated['category_id'],
            'slug' => $slug,
            'sku' => trim((string) $validated['sku']),
            'name' => trim((string) $validated['name']),
            'badge' => trim((string) ($validated['badge'] ?? '')) ?: null,
            'image_path' => $imagePath,
            'unit_type' => $validated['unit_type'],
            'price_retail' => array_key_exists('price_retail', $validated) && $validated['price_retail'] !== null
                ? (int) $validated['price_retail']
                : ($existing ? (int) $existing->price_retail : 0),
            'price_reseller' => array_key_exists('price_reseller', $validated) && $validated['price_reseller'] !== null
                ? (int) $validated['price_reseller']
                : ($existing ? (int) $existing->price_reseller : 0),
            'min_reseller_qty' => array_key_exists('min_reseller_qty', $validated) && $validated['min_reseller_qty'] !== null
                ? (int) $validated['min_reseller_qty']
                : ($existing ? (int) $existing->min_reseller_qty : 3),
            'thickness' => trim((string) $validated['thickness']),
            'material' => trim((string) $validated['material']),
            'origin' => trim((string) $validated['origin']),
            'stock_status' => $validated['stock_status'],
            'description' => trim((string) $validated['description']),
            'standard_sizes_json' => $standardSizes,
            'advisor_tags_json' => $existing?->advisor_tags_json ?? ['rooms' => ['rumah', 'reseller'], 'sizes' => ['sedang'], 'budgets' => ['nyaman']],
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
