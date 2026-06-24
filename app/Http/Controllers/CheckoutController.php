<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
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

        if ($items->count() == 0) {
            return redirect()->route('cart.index');
        }

        $subtotal = $items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shippingCost = 15000;
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'shippingCost',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
        ]);

        $cart = Cart::where('user_id', Auth::id())->first();

        if (! $cart) {
            return redirect()->route('cart.index');
        }

        $items = CartItem::with('product')
            ->where('cart_id', $cart->id)
            ->get();

        DB::transaction(function () use ($request, $items, $cart) {

            $subtotal = $items->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $shippingCost = 15000;
            $total = $subtotal + $shippingCost;

            $order = new Order();
            $order->user_id = Auth::id();
            $order->invoice_number = 'INV-' . time();
            $order->receiver_name = $request->receiver_name;
            $order->phone = $request->phone;
            $order->address = $request->address;
            $order->payment_method = $request->payment_method;
            $order->subtotal = $subtotal;
            $order->shipping_cost = $shippingCost;
            $order->total_amount = $total;
            $order->status = 'pending';
            $order->save();

            foreach ($items as $item) {

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->product_id;
                $orderItem->quantity = $item->quantity;
                $orderItem->price = $item->product->price;
                $orderItem->subtotal = $item->product->price * $item->quantity;
                $orderItem->save();

                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('cart_id', $cart->id)->delete();
        });

        return redirect()->route('dashboard')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}
