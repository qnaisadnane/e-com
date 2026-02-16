<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EcommerceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_shopping_flow()
    {
        // 1. Visit Shop
        $product = Product::factory()->create(['price' => 100]);
        $response = $this->get(route('shop.index'));
        $response->assertStatus(200);
        $response->assertSee($product->name);

        // 2. Add to Cart
        $response = $this->post(route('cart.add', $product->id));
        $response->assertRedirect();
        $this->assertEquals([$product->id => 1], session('cart'));

        // 3. Visit Cart
        $response = $this->get(route('cart.index'));
        $response->assertStatus(200);
        $response->assertSee($product->name);

        // 4. Checkout
        $response = $this->post(route('order.store'), [
            'customer_name' => 'John',
            'customer_surname' => 'Doe',
            'customer_phone' => '123456789',
            'customer_address' => '123 Street',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        // 5. Verify DB
        $this->assertDatabaseHas('orders', [
            'customer_name' => 'John',
            'total_amount' => 100,
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'price' => 100,
            'quantity' => 1,
        ]);
    }

    public function test_localization_switching()
    {
        $response = $this->get(route('lang.switch', 'fr'));
        $response->assertRedirect();
        $this->assertEquals('fr', session('locale'));
        
        // Simulating the middleware effect for next request
        $this->app->setLocale('fr');
        $response = $this->get(route('home'));
        $response->assertSee('Accueil'); // "Home" in French
    }
}
