<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = (float) Payment::whereDate('created_at', today())->sum('amount');
        $activeOrders = Order::whereIn('status', ['received', 'washing', 'drying'])->count();
        $readyOrders = Order::where('status', 'ready')->count();
        $recentOrders = Order::with('customer')->latest()->take(10)->get();
        $byStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status');

        return view('dashboard', compact(
            'todayOrders', 'todayRevenue', 'activeOrders', 'readyOrders', 'recentOrders', 'byStatus'
        ));
    }
}
