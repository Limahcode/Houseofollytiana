<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->product = Product::create([
            'name' => 'Ankara Palazzo Set',
            'slug' => 'ankara-palazzo-set',
            'description' => 'Beautiful Palazzo Set',
            'price' => 20000.00,
            'sale_price' => 18000.00,
            'category' => 'palazzo-sets',
            'images' => ['images/products/palazzo.png'],
            'sizes' => ['S', 'M', 'L'],
            'is_featured' => true,
            'in_stock' => true
        ]);
    }

    public function test_checkout_page_redirects_when_cart_is_empty()
    {
        $response = $this->get('/checkout');
        $response->assertRedirect('/cart');
    }

    public function test_checkout_page_loads_with_items_in_cart()
    {
        session()->put('cart', [
            $this->product->id . '-M' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
                'size' => 'M',
                'quantity' => 1,
                'price' => 18000.00,
                'image' => 'images/products/palazzo.png'
            ]
        ]);

        $response = $this->get('/checkout');
        $response->assertStatus(200);
        $response->assertSee('Contact');
        $response->assertSee('Delivery Information');
        $response->assertSee('Ankara Palazzo Set');
    }

    public function test_order_creation_persists_to_db_and_clears_cart()
    {
        session()->put('cart', [
            $this->product->id . '-M' => [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'slug' => $this->product->slug,
                'size' => 'M',
                'quantity' => 2,
                'price' => 18000.00,
                'image' => 'images/products/palazzo.png'
            ]
        ]);

        $response = $this->post('/checkout/store', [
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '08025034999',
            'shipping_address' => '12 Fashion Blvd',
            'city' => 'Alimosho',
            'state' => 'Lagos State',
            'notes' => 'Call before delivery'
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '08025034999',
            'city' => 'Alimosho',
            'subtotal' => 36000.00,
            'shipping_fee' => 3000.00,
            'total' => 39000.00,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'Ankara Palazzo Set',
            'size' => 'M',
            'quantity' => 2,
            'price' => 18000.00,
            'total' => 36000.00,
        ]);

        $response->assertRedirect('/orders/' . $order->order_number . '/redirect');
        $this->assertFalse(session()->has('cart'));
    }

    public function test_whatsapp_redirect_page_marks_as_sent_and_displays_url()
    {
        // Create an order in DB
        $order = Order::create([
            'order_number' => 'OLLY-TEST-1234',
            'customer_name' => 'Jane Doe',
            'customer_email' => 'jane@example.com',
            'customer_phone' => '08025034999',
            'shipping_address' => '12 Fashion Blvd',
            'city' => 'Alimosho',
            'state' => 'Lagos State',
            'notes' => 'Call before delivery',
            'subtotal' => 36000.00,
            'shipping_fee' => 3000.00,
            'total' => 39000.00,
            'status' => 'pending',
            'whatsapp_sent' => false
        ]);

        $order->items()->create([
            'product_id' => $this->product->id,
            'product_name' => 'Ankara Palazzo Set',
            'size' => 'M',
            'quantity' => 2,
            'price' => 18000.00,
            'total' => 36000.00
        ]);

        $response = $this->get('/orders/OLLY-TEST-1234/redirect');
        
        $response->assertStatus(200);
        $order->refresh();
        $this->assertTrue($order->whatsapp_sent);

        // Assert redirect page has WhatsApp url containing order number, name, and total
        $response->assertSee('OLLY-TEST-1234');
        $response->assertSee('https://wa.me/2348025034999');
        $response->assertSee('Open WhatsApp Manually');
    }
}
