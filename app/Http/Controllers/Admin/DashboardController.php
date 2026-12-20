<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = now()->startOfDay();
        $month = now()->startOfMonth();

        return view('admin.dashboard', [
            'revenueToday' => Order::where('created_at', '>=', $today)->sum('total'),
            'ordersToday' => Order::where('created_at', '>=', $today)->count(),
            'revenueMonth' => Order::where('created_at', '>=', $month)->sum('total'),
            'products' => Product::count(),
            'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'recentOrders' => Order::withCount('items')->latest()->take(5)->get(),
        ]);
    }
}
