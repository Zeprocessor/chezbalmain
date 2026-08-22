<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Services\OrderService;
use App\Services\ReviewService;

class Dashboard extends Component
{
    public function render()
    {
        $orderService = app(OrderService::class);
        $reviewStats = app(ReviewService::class)->getReviewStatistics();
        $orderStats = $orderService->getOrderStatistics();

        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('quantity', '<', 5)->where('quantity', '>', 0)->count();
        $outOfStockProducts = Product::where('quantity', '<=', 0)->count();
        $totalUsers = User::where('is_admin', false)->count();

        $recentOrders = Order::with('user')->latest()->limit(10)->get();
        $pendingReviews = Review::with(['user', 'product'])->where('is_approved', false)->latest()->limit(5)->get();

        return view('livewire.admin.dashboard', [
            'orderStats' => $orderStats,
            'reviewStats' => $reviewStats,
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'lowStockProducts' => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'totalUsers' => $totalUsers,
            'recentOrders' => $recentOrders,
            'pendingReviews' => $pendingReviews,
        ])->layout('layouts.admin', ['title' => 'Dashboard']);
    }
}
