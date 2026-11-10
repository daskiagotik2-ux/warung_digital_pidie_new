<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $favorites = $request->user()->wishlists()
            ->with(['product' => fn ($query) => $query->with(['store', 'category'])->withCount('reviews')->withAvg('reviews', 'rating')])
            ->latest()
            ->paginate(12);

        return view('wishlist.index', compact('favorites'));
    }

    public function store(Request $request, Product $product)
    {
        $request->user()->wishlists()->firstOrCreate(['product_id' => $product->id]);

        return back()->with('success', 'Produk ditambahkan ke favorit.');
    }

    public function destroy(Request $request, Product $product)
    {
        $request->user()->wishlists()->where('product_id', $product->id)->delete();

        return back()->with('success', 'Produk dihapus dari favorit.');
    }
}
