<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // View cart
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    // Add product to session cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $product = Product::where('id', $request->product_id)->where('status', 'A')->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found or inactive!');
        }

        $cart = session()->get('cart', []);

        // Since it's a digital product, we only allow 1 item per product in the cart (no quantity)
        if (isset($cart[$product->id])) {
            return redirect()->route('cart.index')->with('info', 'Product is already in your cart!');
        }

        $cart[$product->id] = [
            'id' => $product->id,
            'name' => $product->product_name,
            'price' => $product->product_price,
            'image' => $product->product_image,
            'slug' => $product->slug,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully!');
    }

    // Remove product from session cart
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Product removed from cart successfully!');
        }

        return redirect()->back()->with('error', 'Product not found in cart!');
    }
}
