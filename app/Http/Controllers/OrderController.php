<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::take(6)->get();
        return view('home', compact('featuredProducts'));
    }

    public function create()
    {
        $cart = Session::get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('shop.index')->with('error', __('Your cart is empty'));
        }
        
        $total = 0;
        $products = Product::whereIn('id', array_keys($cart))->get();
        foreach($products as $product) {
            $total += $product->price * $cart[$product->id];
        }

        return view('checkout.index', compact('total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_surname' => 'required|string|max:255',
            'customer_address' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        $cart = Session::get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('shop.index');
        }

        try {
            DB::beginTransaction();

            $totaldAmount = 0;
            $products = Product::whereIn('id', array_keys($cart))->get();
            
            // Calculate total first
            foreach($products as $product) {
                $totaldAmount += $product->price * $cart[$product->id];
            }

            $order = Order::create(array_merge($validated, ['total_amount' => $totaldAmount]));

            foreach($products as $product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $cart[$product->id],
                    'price' => $product->price,
                ]);
            }

            DB::commit();
            
            Session::forget('cart');

            return redirect()->route('home')->with('success', __('Order placed successfully!'));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
