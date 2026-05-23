<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();

        // If you have orders table later:
        // $totalOrders = Order::count();
        // $totalRevenue = Order::sum('total_amount');

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalUsers'
        ));
    }
}
