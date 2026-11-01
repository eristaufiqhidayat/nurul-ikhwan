<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::with('user')->orderByDesc('id')->paginate(15);
        return view('admin.shop.index', compact('shops'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('admin.shop.create', compact('users'));
    }

    public function store(Request $request)
    {
        Shop::create($this->validateData($request));
        return redirect()->route('admin.shop.index')->with('success', 'Toko berhasil ditambahkan.');
    }

    public function edit(Shop $shop)
    {
        $users = User::orderBy('name')->get();
        return view('admin.shop.edit', compact('shop', 'users'));
    }

    public function update(Request $request, Shop $shop)
    {
        $shop->update($this->validateData($request));
        return redirect()->route('admin.shop.index')->with('success', 'Toko berhasil diperbarui.');
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();
        return redirect()->route('admin.shop.index')->with('success', 'Toko berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
