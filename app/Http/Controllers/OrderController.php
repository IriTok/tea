<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $user = Auth::user();

        $breadcrumbs = [
            'Главная' => route('home'),
            'Корзина' => route('cart.index'),
            'Оформление' => null,
        ];

        return view('order', compact('cart', 'total', 'user', 'breadcrumbs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_method' => 'required|in:pickup,delivery',
            'address' => 'required_if:delivery_method,delivery|nullable|string|max:255',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'new',
            'total' => $total,
            'delivery_method' => $request->delivery_method,
            'address' => $request->address,
        ]);

        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price_at_moment' => $item['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Заказ оформлен');
    }

    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->orderBy('id', 'desc')
            ->get();

        $breadcrumbs = [
            'Главная' => route('home'),
            'Заказы' => null,
        ];

        return view('profile.orders', compact('orders', 'breadcrumbs'));
    }
}