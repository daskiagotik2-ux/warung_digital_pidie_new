<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'seller') {
            $store = $user->store()->first();
            if (! $store) {
                return redirect()->route('seller.store.form');
            }
            $user->setRelation('store', $store);

            $products = $store->products()->latest()->take(6)->get();
            $orders = Order::whereHas('items.product', fn ($query) => $query->where('store_id', $store->id))
                ->with('user', 'items')->distinct()->latest()->take(8)->get();

            return view('dashboard.seller', compact('products', 'orders'));
        }
        if ($user->role === 'admin') {
            return view('dashboard.admin', [
                'userCount' => User::count(),
                'sellerCount' => User::where('role', 'seller')->count(),
                'productCount' => Product::count(),
                'categoryCount' => Category::count(),
                'storeCount' => Store::count(),
                'orderCount' => Order::count(),
                'recentOrders' => Order::with('user')->latest()->take(8)->get(),
                'salesByMonth' => Order::where('status', 'completed')->get(['created_at', 'total'])
                    ->groupBy(fn (Order $order) => $order->created_at->format('m'))
                    ->map(fn ($orders, $month) => ['month' => $month, 'total' => $orders->sum('total')])
                    ->values(),
            ]);
        }

        $orders = $user->orders()->with('items')->latest()->take(5)->get();
        $favorites = $user->wishlists()
            ->with(['product' => fn ($query) => $query->with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')])
            ->latest()->take(4)->get();
        $orderStats = [
            'total' => $user->orders()->count(),
            'processing' => $user->orders()->whereIn('status', ['processing', 'shipped'])->count(),
            'completed' => $user->orders()->where('status', 'completed')->count(),
            'cartItems' => $user->cart()->with('items')->first()?->items->sum('quantity') ?? 0,
        ];

        return view('dashboard.buyer', compact('orders', 'favorites', 'orderStats'));
    }
}
