<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_fails_when_stock_insufficient_and_does_not_deduct_stock_or_clear_cart()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($user, 'sanctum');

        // Add 7 to cart
        $this->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'qty' => 7,
        ]);

        // Checkout should fail
        $response = $this->postJson('/api/cart/checkout');
        $response->assertStatus(400);
        $response->assertJson(['message' => 'Insufficient stock for ' . $product->name]);

        // Stock should still be 5
        $product->refresh();
        $this->assertEquals(5, $product->stock);

        // Cart should still have items
        $cartResponse = $this->getJson('/api/cart');
        $cartResponse->assertStatus(200);
        $this->assertCount(1, $cartResponse->json('items'));
    }
}
