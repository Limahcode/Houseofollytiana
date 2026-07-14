<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add products before checking out.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $shippingFee = config('ollytiana.shipping_fee', 3000.00);
        $total = $subtotal + $shippingFee;

        return view('checkout.index', compact('cart', 'subtotal', 'shippingFee', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $shippingFee = config('ollytiana.shipping_fee', 3000.00);
        $total = $subtotal + $shippingFee;
        $orderNumber = 'OLLY-' . date('Ymd') . '-' . rand(1000, 9999);

        try {
            DB::beginTransaction();

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'notes' => $request->notes,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => 'pending',
                'whatsapp_sent' => false
            ]);

            foreach ($cart as $key => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'size' => $item['size'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            DB::commit();
            
            // Clear cart
            session()->forget('cart');

            return redirect()->route('checkout.redirect', $order->order_number)
                ->with('success', 'Order created successfully! Redirecting to WhatsApp...');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'An error occurred while placing your order. Please try again. ' . $e->getMessage());
        }
    }

    public function redirect($orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        
        $whatsappPhone = config('ollytiana.whatsapp_phone', '2348025034999');
        $currencySymbol = config('ollytiana.currency_symbol', '₦');
        
        // Build beautiful text message
        $message = "Hello House of Ollytiana, I would like to confirm my order.\n\n";
        $message .= "*Order Number:* #" . $order->order_number . "\n";
        $message .= "*Customer Name:* " . $order->customer_name . "\n";
        $message .= "*Phone:* " . $order->customer_phone . "\n";
        $message .= "*Email:* " . $order->customer_email . "\n";
        $message .= "*Shipping Address:* " . $order->shipping_address . ", " . $order->city . ", " . $order->state;
        if ($order->postal_code) {
            $message .= " (" . $order->postal_code . ")";
        }
        $message .= "\n\n";
        
        $message .= "*Items Ordered:*\n";
        foreach ($order->items as $item) {
            $message .= "- " . $item->quantity . "x " . $item->product_name . " (Size: " . $item->size . ") - " . $currencySymbol . number_format($item->price, 2) . " (" . $currencySymbol . number_format($item->total, 2) . ")\n";
        }
        $message .= "\n";
        
        $message .= "*Subtotal:* " . $currencySymbol . number_format($order->subtotal, 2) . "\n";
        $message .= "*Shipping:* " . $currencySymbol . number_format($order->shipping_fee, 2) . "\n";
        $message .= "*Total:* " . $currencySymbol . number_format($order->total, 2) . "\n\n";
        
        if ($order->notes) {
            $message .= "*Notes:* " . $order->notes . "\n\n";
        }
        
        $message .= "Please provide payment instructions and delivery estimates. Thank you!";
        
        $whatsappUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $whatsappPhone) . "?text=" . urlencode($message);

        // Update the order's whatsapp_sent status to true
        $order->update(['whatsapp_sent' => true]);

        return view('checkout.redirect', compact('order', 'whatsappUrl'));
    }
}
