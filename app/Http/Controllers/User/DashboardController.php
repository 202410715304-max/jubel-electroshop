<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $myOrders = Order::where('user_id', Auth::id())->count();

        $pendingOrders = Order::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        $completedOrders = Order::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->count();

        $latestProducts = Product::with(['category', 'brand'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'myOrders',
            'pendingOrders',
            'completedOrders',
            'latestProducts'
        ));
    }
}