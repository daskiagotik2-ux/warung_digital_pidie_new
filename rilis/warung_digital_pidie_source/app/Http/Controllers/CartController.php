<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->with('items.product.store')->first();

        return view('cart.index', compact('cart'));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:99']]);
        $quantity = $data['quantity'] ?? 1;
        abort_if($product->stock < $quantity, 422, 'Stok produk tidak mencukupi.');

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity += $quantity;
        abort_if($item->quantity > $product->stock, 422, 'Jumlah melebihi stok yang tersedia.');
        $item->save();

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        abort_if($data['quantity'] > $item->product->stock, 422, 'Jumlah melebihi stok yang tersedia.');
        $item->update($data);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
        $item->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
