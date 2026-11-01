<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Order;
use App\Models\Product;
use App\Models\TabunganQurban;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'barang' => Barang::count(),
            'orders' => Order::count(),
            'tabungan_qurban' => TabunganQurban::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
