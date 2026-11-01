<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('items.product')->orderByDesc('id')->paginate(15);
        return view('admin.cart.index', compact('carts'));
    }

    public function show(Cart $cart)
    {
        $cart->load('items.product');
        return view('admin.cart.show', compact('cart'));
    }

    public function destroy(Cart $cart)
    {
        $cart->items()->delete();
        $cart->delete();

        return redirect()->route('admin.cart.index')->with('success', 'Keranjang berhasil dihapus.');
    }
}
