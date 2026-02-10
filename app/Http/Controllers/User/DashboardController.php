<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Stats
        $totalOrders = \App\Models\Order::where('user_id', $user->id)->count();
        $activeOrders = \App\Models\Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing', 'shipped'])
            ->count();
        $completedOrders = \App\Models\Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        // Recent Activity (Last 5 orders)
        $recentOrders = \App\Models\Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('totalOrders', 'activeOrders', 'completedOrders', 'recentOrders'));
    }
}
