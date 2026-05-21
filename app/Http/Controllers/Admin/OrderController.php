<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'items.product',
            'payment'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'order_status' => $request->order_status,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Order updated successfully');
    }
}