<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('merchant_id', session('merchant_id'))
            ->with(['customer', 'menu'])
            ->latest()
            ->get();
        return view('merchant.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->merchant_id != session('merchant_id')) {
            abort(403);
        }
        $order->load(['customer', 'menu', 'merchant']);
        return view('merchant.orders.show', compact('order'));
    }

    public function updateStatus(Order $order, \Illuminate\Http\Request $request)
    {
        if ($order->merchant_id != session('merchant_id')) {
            abort(403);
        }
        $request->validate(['status' => 'required|in:pending,confirmed,delivered,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
