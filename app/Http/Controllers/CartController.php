<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index() {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $breadcrumbs = [
            'Главная' => route('home'),
            'Корзина' => null,
        ];
        return view('cart', compact('cart', 'total', 'breadcrumbs'));
    }

    public function add(Request $request, $id){
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = max(1, (int) $request->input('quantity', 1));

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'image' => $product->image,
                'price' => $product->price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            $count = array_sum(array_column($cart, 'quantity'));
            return response()->json(['ok' => true, 'count' => $count]);
        }

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int) $request->input('quantity', 1));
            session()->put('cart', $cart);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'ok' => true,
            'count' => array_sum(array_column($cart, 'quantity')),
            'total' => $total,
        ]);
    }

    public function remove($id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Товар удалён из корзины');
    }
}
