<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('address')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('id')->paginate(15)->withQueryString();
        return view('admin.order.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'address');
        return view('admin.order.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'max:50'],
            'payment_status' => ['required', 'string', 'max:50'],
        ]);
        $order->update($data);

        return redirect()->route('admin.order.show', $order)->with('success', 'Status order berhasil diperbarui.');
    }
}
