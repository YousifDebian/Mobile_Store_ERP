<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $inStock       = Product::where('quantity', '>=', 20)->count();
        $lowStock      = Product::where('quantity', '>', 0)->where('quantity', '<', 20)->count();
        $outOfStock    = Product::where('quantity', 0)->count();
        $recentProducts = Product::latest()->take(5)->get();

        $totalOrders   = Order::count();
        $pendingOrders = Order::where('order_status', 'Pending')->count();
        $shippedOrders = Order::where('order_status', 'Shipped')->count();
        $cancelledOrders = Order::where('order_status', 'Cancelled')->count();
        $recentOrders  = Order::latest()->take(5)->get();

        $userRole = Auth::user()->role ?? 'inventory_manager';

        $ordersChartData = [
            $pendingOrders,
            $shippedOrders,
            $cancelledOrders
        ];

        $stockChartData = [
            $inStock,
            $lowStock,
            $outOfStock
        ];

        return view('manager.dashboard', compact(
            'totalProducts',
            'inStock',
            'lowStock',
            'outOfStock',
            'recentProducts',
            'recentOrders',
            'totalOrders',
            'pendingOrders',
            'shippedOrders',
            'cancelledOrders',
            'ordersChartData',
            'stockChartData',
            'userRole'
        ));
    }
}
