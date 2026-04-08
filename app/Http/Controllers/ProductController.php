<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'user'])
            ->where('status', 'active')
            ->latest()
            ->get();

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load([
            'category',
            'user',
            'reviews.user',
        ]);

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);

        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Maak een unieke slug per user
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $count = 1;

        while (Product::where('user_id', auth()->id())
                      ->where('slug', $slug)
                      ->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'status' => 'active',
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'] ?? null,
        ]);

        return redirect()
            ->route('products.my')
            ->with('success', 'Product succesvol aangemaakt.');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        // Maak een unieke slug per user (exclusief dit product)
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $count = 1;

        while (Product::where('user_id', auth()->id())
                      ->where('slug', $slug)
                      ->where('id', '!=', $product->id)
                      ->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $product->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'] ?? null,
        ]);

        return redirect()
            ->route('products.my')
            ->with('success', 'Product succesvol bijgewerkt.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()
            ->route('products.my')
            ->with('success', 'Product succesvol verwijderd.');
    }

    public function myProducts()
    {
        $products = Product::with(['category', 'user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('products.my-products', compact('products'));
    }
}