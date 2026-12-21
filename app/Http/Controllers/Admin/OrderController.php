<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->orderBy('id', 'desc')->get();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Заказы' => null,
        ];
        
        return view('admin.orders.index', compact('orders','breadcrumbs'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Заказы' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.orders.show', compact('order', 'breadcrumbs'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:new,processing,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.show', $order->id)->with('success', 'Статус обновлён');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Заказ удалён');
    }
}