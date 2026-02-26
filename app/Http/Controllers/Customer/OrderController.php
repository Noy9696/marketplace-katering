<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Menu $menu)
    {
        $menu->load('merchant');
        return view('customer.orders.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'delivery_date' => 'required|date|after_or_equal:today',
            'delivery_address' => 'required',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $totalPrice = $menu->price * $request->quantity;

        $invoiceNumber = 'INV-' . strtoupper(uniqid());

        Order::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => session('customer_id'),
            'merchant_id' => $menu->merchant_id,
            'menu_id' => $menu->id,
            'quantity' => $request->quantity,
            'unit_price' => $menu->price,
            'total_price' => $totalPrice,
            'delivery_date' => $request->delivery_date,
            'delivery_address' => $request->delivery_address,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan berhasil dibuat! Nomor invoice: ' . $invoiceNumber);
    }

    public function index()
    {
        $orders = Order::where('customer_id', session('customer_id'))
            ->with(['merchant', 'menu'])
            ->latest()
            ->get();
        return view('customer.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->customer_id != session('customer_id')) {
            abort(403);
        }
        $order->load(['customer', 'merchant', 'menu']);
        return view('customer.orders.show', compact('order'));
    }
}
