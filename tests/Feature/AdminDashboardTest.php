<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_loads_correctly()
    {
        // Create Admin User
        $user = User::factory()->create();

        // Create Order with Items
        $order = Order::create([
            'customer_name' => 'Test Customer',
            'customer_surname' => 'Test Surname',
            'customer_phone' => '1234567890',
            'customer_address' => 'Test Address',
            'status' => 'completed',
            'total_amount' => 200,
        ]);

        $product = Product::factory()->create(['price' => 100]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
        ]);

        // Act as Admin
        $response = $this->actingAs($user)->get('/dashboard');

        // Assert
        $response->assertStatus(200);
        $response->assertSee('Total Orders');
        $response->assertSee('200.00'); // Revenue
        $response->assertSee('Test Customer');
    }
}
