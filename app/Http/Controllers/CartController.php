<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        $items = collect();

        if ($cart) {
            $items = CartItem::with('product')
                ->where('cart_id', $cart->id)
                ->get();
        }

        return view('cart.index', compact('cart', 'items'));
    }

    public function add(Product $product)
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if (! $cart) {
            $cart = new Cart();
            $cart->user_id = Auth::id();
            $cart->save();
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->quantity = $item->quantity + 1;
            $item->save();
        } else {
            $item = new CartItem();
            $item->cart_id = $cart->id;
            $item->product_id = $product->id;
            $item->quantity = 1;
            $item->save();
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}