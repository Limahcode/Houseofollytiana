<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create sample product for testing
        Product::create([
            'name' => 'Ankara Gown Test',
            'slug' => 'ankara-gown-test',
            'description' => 'A test description for Ankara Gown',
            'price' => 20000.00,
            'sale_price' => 15000.00,
            'category' => 'ankara-gowns',
            'images' => ['images/products/test.png'],
            'sizes' => ['S', 'M', 'L'],
            'is_featured' => true,
            'in_stock' => true
        ]);
    }

    public function test_catalog_page_loads_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ankara Gown Test');
    }

    public function test_product_detail_page_loads_successfully()
    {
        $response = $this->get('/products/ankara-gown-test');
        $response->assertStatus(200);
        $response->assertSee('Ankara Gown Test');
        $response->assertSee('₦15,000.00');
    }

    public function test_add_to_cart_redirects_and_updates_session()
    {
        $product = Product::first();

        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 2
        ]);

        $response->assertRedirect('/cart');
        
        $cartKey = $product->id . '-M';
        $this->assertTrue(session()->has('cart'));
        $this->assertEquals(2, session('cart')[$cartKey]['quantity']);
        $this->assertEquals(15000.00, session('cart')[$cartKey]['price']);
    }

    public function test_add_to_cart_fails_for_invalid_size()
    {
        $product = Product::first();

        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'size' => 'XXL', // Not in S, M, L
            'quantity' => 1
        ]);

        $response->assertRedirect();
        $this->assertFalse(session()->has('cart'));
    }

    public function test_update_cart_quantity()
    {
        $product = Product::first();
        $cartKey = $product->id . '-M';

        // Set initial session
        session()->put('cart', [
            $cartKey => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'size' => 'M',
                'quantity' => 2,
                'price' => 15000.00,
                'image' => 'images/products/test.png'
            ]
        ]);

        $response = $this->post('/cart/update', [
            'cart_key' => $cartKey,
            'quantity' => 5
        ]);

        $response->assertRedirect('/cart');
        $this->assertEquals(5, session('cart')[$cartKey]['quantity']);
    }

    public function test_remove_from_cart()
    {
        $product = Product::first();
        $cartKey = $product->id . '-M';

        session()->put('cart', [
            $cartKey => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'size' => 'M',
                'quantity' => 2,
                'price' => 15000.00,
                'image' => 'images/products/test.png'
            ]
        ]);

        $response = $this->post('/cart/remove', [
            'cart_key' => $cartKey
        ]);

        $response->assertRedirect('/cart');
        $this->assertEmpty(session('cart'));
    }
}
