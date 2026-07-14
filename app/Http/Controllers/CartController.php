<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $shippingFee = config('ollytiana.shipping_fee', 3000.00);
        $total = $subtotal + $shippingFee;

        return view('cart.index', compact('cart', 'subtotal', 'shippingFee', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Ensure size is supported by product
        if (!in_array($request->size, $product->sizes)) {
            return redirect()->back()->with('error', 'Selected size is not available for this product.');
        }

        $cartKey = $request->product_id . '-' . $request->size;
        $cart = session()->get('cart', []);

        // Use sale_price if available, otherwise regular price
        $price = $product->final_price;
        $image = !empty($product->images) ? $product->images[0] : 'images/placeholder.png';

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'size' => $request->size,
                'quantity' => $request->quantity,
                'price' => (float)$price,
                'image' => $image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->cart_key])) {
            if ($request->quantity <= 0) {
                unset($cart[$request->cart_key]);
            } else {
                $cart[$request->cart_key]['quantity'] = $request->quantity;
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->cart_key])) {
            unset($cart[$request->cart_key]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
