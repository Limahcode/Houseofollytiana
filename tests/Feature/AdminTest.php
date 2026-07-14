<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $normalUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard admin user credentials
        $this->adminUser = User::create([
            'name' => 'Ollytiana Admin',
            'email' => 'admin@houseofollytiana.com',
            'password' => bcrypt('admin123')
        ]);

        // Create a non-admin user
        $this->normalUser = User::create([
            'name' => 'Regular Customer',
            'email' => 'test@example.com',
            'password' => bcrypt('password')
        ]);
    }

    public function test_unauthenticated_user_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_gets_logged_out_when_accessing_admin()
    {
        $response = $this->actingAs($this->normalUser)->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
        $this->assertFalse(\Auth::check());
    }

    public function test_admin_can_login_with_valid_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@houseofollytiana.com',
            'password' => 'admin123'
        ]);

        $response->assertRedirect('/admin');
        $this->assertTrue(\Auth::check());
        $this->assertEquals($this->adminUser->id, \Auth::id());
    }

    public function test_admin_fails_login_with_invalid_credentials()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@houseofollytiana.com',
            'password' => 'wrongpassword'
        ]);

        $response->assertRedirect();
        $this->assertFalse(\Auth::check());
    }

    public function test_admin_can_access_dashboard_and_see_metrics()
    {
        // Seed order
        Order::create([
            'order_number' => 'OLLY-STATS-1',
            'customer_name' => 'Jane Customer',
            'customer_email' => 'jane@customer.com',
            'customer_phone' => '08025034999',
            'shipping_address' => '1 Main St',
            'city' => 'Alimosho',
            'state' => 'Lagos State',
            'subtotal' => 10000.00,
            'shipping_fee' => 3000.00,
            'total' => 13000.00,
            'status' => 'completed'
        ]);

        $response = $this->actingAs($this->adminUser)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('₦13,000.00'); // Total Revenue
        $response->assertSee('Jane Customer');
    }

    public function test_admin_can_upload_a_new_product()
    {
        // Use local disk upload mapping
        Storage::fake('public');

        $imageFile = UploadedFile::fake()->create('dress.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->adminUser)->post('/admin/products', [
            'name' => 'New Ankara Dress',
            'slug' => 'new-ankara-dress',
            'description' => 'Beautiful luxury dress description',
            'price' => 25000.00,
            'sale_price' => 20000.00,
            'category' => 'dresses',
            'sizes' => ['M', 'L'],
            'image' => $imageFile,
            'is_featured' => 1,
            'in_stock' => 1
        ]);

        $response->assertRedirect('/admin/products');
        
        $this->assertDatabaseHas('products', [
            'name' => 'New Ankara Dress',
            'slug' => 'new-ankara-dress',
            'price' => 25000.00,
            'sale_price' => 20000.00,
            'category' => 'dresses',
            'is_featured' => true,
            'in_stock' => true
        ]);

        $product = Product::where('slug', 'new-ankara-dress')->first();
        $this->assertNotNull($product);
        $this->assertCount(1, $product->images);
        
        // Assert that the image file was created in the public directory
        $imagePath = public_path($product->images[0]);
        $this->assertTrue(file_exists($imagePath));

        // Cleanup created file
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    public function test_admin_can_update_product()
    {
        $product = Product::create([
            'name' => 'Old Dress Name',
            'slug' => 'old-dress-name',
            'description' => 'Old description',
            'price' => 15000.00,
            'category' => 'womens-wear',
            'images' => ['images/products/old.jpg'],
            'sizes' => ['S', 'M'],
            'is_featured' => false,
            'in_stock' => true
        ]);

        $response = $this->actingAs($this->adminUser)->put('/admin/products/' . $product->id, [
            'name' => 'Updated Dress Name',
            'slug' => 'updated-dress-name',
            'description' => 'Updated description details',
            'price' => 18000.00,
            'sale_price' => 15000.00,
            'category' => 'womens-wear',
            'sizes' => ['S', 'M', 'L'],
            'is_featured' => 1,
            'in_stock' => 0
        ]);

        $response->assertRedirect('/admin/products');
        
        $product->refresh();
        $this->assertEquals('Updated Dress Name', $product->name);
        $this->assertEquals(18000.00, (float)$product->price);
        $this->assertEquals(15000.00, (float)$product->sale_price);
        $this->assertEquals('updated-dress-name', $product->slug);
        $this->assertTrue($product->is_featured);
        $this->assertFalse($product->in_stock);
        $this->assertEquals(['images/products/old.jpg'], $product->images); // Maintained old image
    }

    public function test_admin_can_delete_product()
    {
        $product = Product::create([
            'name' => 'Dress To Delete',
            'slug' => 'dress-to-delete',
            'description' => 'description',
            'price' => 15000.00,
            'category' => 'dresses',
            'images' => ['images/products/old.jpg'],
            'sizes' => ['S'],
            'is_featured' => false,
            'in_stock' => true
        ]);

        $response = $this->actingAs($this->adminUser)->delete('/admin/products/' . $product->id);
        $response->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_update_order_status()
    {
        $order = Order::create([
            'order_number' => 'OLLY-ORDER-TO-PROCESS',
            'customer_name' => 'Jane Customer',
            'customer_email' => 'jane@customer.com',
            'customer_phone' => '08025034999',
            'shipping_address' => '1 Main St',
            'city' => 'Alimosho',
            'state' => 'Lagos State',
            'subtotal' => 10000.00,
            'shipping_fee' => 3000.00,
            'total' => 13000.00,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->adminUser)->patch('/admin/orders/' . $order->id . '/status', [
            'status' => 'completed'
        ]);

        $response->assertRedirect();
        
        $order->refresh();
        $this->assertEquals('completed', $order->status);
    }
}
