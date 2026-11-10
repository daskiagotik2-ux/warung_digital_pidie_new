<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless(
            $request->user()->orders()->where('status', 'completed')
                ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))->exists(),
            403,
            'Ulasan hanya dapat diberikan setelah pesanan produk selesai.'
        );

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
        $request->user()->reviews()->updateOrCreate(
            ['product_id' => $product->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return redirect()->route('products.show', $product)->with('success', 'Terima kasih, ulasan Anda berhasil disimpan.');
    }
}
