<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->latest()->get();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $revenue = Order::where('status', 'completed')->sum('total_amount');

        return view('dashboard', compact('orders', 'totalOrders', 'pendingOrders', 'revenue'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update($validated);

        return redirect()->route('dashboard')->with('success', 'Order status updated.');
    }
}
