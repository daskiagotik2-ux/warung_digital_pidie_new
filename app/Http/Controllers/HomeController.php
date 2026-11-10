<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::withCount('products')->get(),
            'featuredProducts' => Product::with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')->latest()->take(8)->get(),
            'bestSellers' => Product::with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')->orderByDesc('sold_count')->take(4)->get(),
            'stores' => Store::with(['featuredProduct'])->withCount('products')->latest()->take(3)->get(),
            'storeCount' => Store::count(),
            'districtCount' => Store::query()->distinct()->count('district'),
            'districts' => $this->districts(),
        ]);
    }

    public static function districts(): array
    {
        return ['Sigli', 'Mutiara', 'Mutiara Timur', 'Sakti', 'Padang Tiji', 'Delima', 'Tangse', 'Glumpang Tiga', 'Pidie lainnya'];
    }
}
