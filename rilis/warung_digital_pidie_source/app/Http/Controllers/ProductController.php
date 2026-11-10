<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'district' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,bestselling'],
        ]);

        $products = Product::with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(function ($search) use ($term) {
                $search->where('name', 'like', "%{$term}%")->orWhere('description', 'like', "%{$term}%");
            }))
            ->when($filters['category'] ?? null, fn ($query, $slug) => $query->whereHas('category', fn ($category) => $category->where('slug', $slug)))
            ->when($filters['district'] ?? null, fn ($query, $district) => $query->whereHas('store', fn ($store) => $store->where('district', $district)))
            ->when(isset($filters['min_price']), fn ($query) => $query->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($query) => $query->where('price', '<=', $filters['max_price']));

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $products->orderBy('price'),
            'price_desc' => $products->orderByDesc('price'),
            'bestselling' => $products->orderByDesc('sold_count'),
            default => $products->latest(),
        };

        return view('products.index', [
            'products' => $products->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'districts' => HomeController::districts(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['store', 'category', 'reviews.user']);
        $isFavorite = auth()->check()
            && auth()->user()->wishlists()->where('product_id', $product->id)->exists();
        $canReview = auth()->check()
            && auth()->user()->orders()->where('status', 'completed')
                ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))->exists();
        $userReview = auth()->user()?->reviews()->where('product_id', $product->id)->first();
        $related = Product::with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related', 'isFavorite', 'canReview', 'userReview'));
    }

    public function store(Store $store)
    {
        $products = $store->products()->with(['category', 'store'])->withCount('reviews')->withAvg('reviews', 'rating')->latest()->paginate(12);

        return view('stores.show', compact('store', 'products'));
    }
}
