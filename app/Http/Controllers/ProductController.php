<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $products = Product::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        Product::query()->create([
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => trim($validated['name']),
            'category_id' => ! empty($validated['category_id']) ? $validated['category_id'] : null,
            'unit' => trim($validated['unit'] ?? ($validated['selling_price'] > 0 ? 'pcs' : 'kg')),
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
            'purchase_price_kg' => $validated['purchase_price_kg'] ?? 0,
            'selling_price_kg' => $validated['selling_price_kg'] ?? 0,
            'stock' => $validated['stock'] ?? 0,
            'stock_kg' => $validated['stock_kg'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 5,
            'is_active' => true,
        ]);

        return redirect()
            ->route('products.index')
            ->with('status', 'Data kue berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);

        $product->update([
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => trim($validated['name']),
            'category_id' => ! empty($validated['category_id']) ? $validated['category_id'] : null,
            'unit' => trim($validated['unit'] ?? $product->unit),
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
            'purchase_price_kg' => $validated['purchase_price_kg'] ?? 0,
            'selling_price_kg' => $validated['selling_price_kg'] ?? 0,
            'stock' => $validated['stock'] ?? 0,
            'stock_kg' => $validated['stock_kg'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? $product->min_stock,
        ]);

        return redirect()
            ->route('products.index')
            ->with('status', 'Data kue berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('status', 'Data kue berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($ignoreId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'unit' => ['nullable', 'string', 'max:30'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'purchase_price_kg' => ['nullable', 'numeric', 'min:0'],
            'selling_price_kg' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'numeric', 'min:0'],
            'stock_kg' => ['nullable', 'numeric', 'min:0'],
            'min_stock' => ['nullable', 'numeric', 'min:0'],
        ], [
            'sku.required' => 'Kode kue wajib diisi.',
            'sku.unique' => 'Kode kue sudah digunakan.',
            'name.required' => 'Nama kue wajib diisi.',
        ]);

        $pricePcs = (float) ($validated['selling_price'] ?? 0);
        $priceKg = (float) ($validated['selling_price_kg'] ?? 0);

        if ($pricePcs <= 0 && $priceKg <= 0) {
            throw ValidationException::withMessages([
                'selling_price' => 'Isi minimal salah satu harga jual: Harga Jual per Pcs atau Harga Jual per Kg.',
            ]);
        }

        return $validated;
    }
}
