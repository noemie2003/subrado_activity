<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $products = Product::with(['supplier', 'inventory'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->category, fn($q, $category) => $q->where('category', $category))
            ->latest()
            ->paginate(10)
            ->through(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'category' => $product->category,

                    'supplier' => $product->supplier?->name,
                    'quantity' => $product->inventory?->quantity ?? 0,
                ];
            });

        return Inertia::render('Products/Index', [
            'products' => $products,
            'filters'  => $request->only(['search', 'category']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Products/Create', [
            'suppliers' => Supplier::active()->select('id', 'name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        // ✅ Auto inventory
        $product->inventory()->create([
            'quantity' => 0,
            'reorder_level' => 10,
            'location' => 'Unassigned',
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product): Response
    {
        return Inertia::render('Products/Show', [
            'product' => $product->load(['supplier', 'inventory']),
        ]);
    }

    public function edit(Product $product): Response
    {
        return Inertia::render('Products/Edit', [
            'product' => $product->load('supplier'),
            'suppliers' => Supplier::active()->select('id', 'name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // ✅ also delete inventory (important)
        $product->inventory()?->delete();

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}