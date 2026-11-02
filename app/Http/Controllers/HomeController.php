<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PageInfo;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $productsByCategory = Product::query()
            ->where('status', 'active')
            ->with('category', 'shop')
            ->orderByDesc('id')
            ->get()
            ->groupBy(fn ($p) => $p->category->name ?? 'Lainnya')
            ->map(fn ($items) => $items->take(8));

        $kegiatan = PageInfo::where('category', 'kegiatan')->orderByDesc('id')->take(6)->get();
        $kajian = PageInfo::where('category', 'kajian')->orderByDesc('id')->take(6)->get();
        $info = PageInfo::where('category', 'qurban')->orderByDesc('id')->first();

        return view('home', compact('productsByCategory', 'kegiatan', 'kajian', 'info'));
    }

    public function produk(Product $produk)
    {
        $produk->load('category', 'shop');
        return view('produk-detail', ['product' => $produk]);
    }

    public function info(PageInfo $info)
    {
        return view('info-detail', ['info' => $info]);
    }
}
