<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        $cartItems = [];

        if(count($cart) > 0) {
            $products = Product::whereIn('id', array_keys($cart))->get();
            foreach($products as $product) {
                $quantity = $cart[$product->id];
                $subtotal = $product->price * $quantity;
                $total += $subtotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = Session::get('cart', []);
        
        if(isset($cart[$id])) {
            $cart[$id]++;
        } else {
            $cart[$id] = 1;
        }

        Session::put('cart', $cart);
        
        return redirect()->back()->with('success', __('Product added to cart!'));
    }

    public function update(Request $request, $id)
    {
        $quantity = $request->input('quantity');
        $cart = Session::get('cart', []);
        
        if(isset($cart[$id])) {
            if($quantity > 0) {
                $cart[$id] = $quantity;
            } else {
                unset($cart[$id]);
            }
            Session::put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', __('Cart updated!'));
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', __('Product removed from cart!'));
    }
}
