<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase; // Use in-memory database for tests if configured, or transactions

    /**
     * A basic feature test example.
     */
    public function test_landing_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSeeText('LuxeJackets');
    }

    public function test_order_submission(): void
    {
        $product = Product::factory()->create();

        $response = $this->post('/order', [
            'product_id' => $product->id,
            'customer_name' => 'John',
            'customer_surname' => 'Doe',
            'customer_address' => '123 Main St',
            'customer_phone' => '555-1234',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John',
            'product_id' => $product->id,
        ]);
    }
}
