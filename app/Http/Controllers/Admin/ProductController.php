<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('shop', 'category')
            ->when($request->q, fn ($q) => $q->where('name', 'like', "%{$request->q}%"))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        $shops = Shop::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.product.create', compact('shops', 'categories'));
    }

    public function store(Request $request)
    {
        Product::create($this->validateData($request));
        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $shops = Shop::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.product.edit', compact('product', 'shops', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validateData($request));
        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.product.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'shop_id' => ['required', 'exists:shops,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:50'],
        ]);
    }
}
