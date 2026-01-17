<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_to_cart_works_and_merges_duplicates()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10]);

        $token = $user->createToken('test')->plainTextToken;

        // Add item first time
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'qty' => 2,
        ]);

        $response->assertStatus(200);

        // Check database
        $this->assertDatabaseHas('carts', ['user_id' => $user->id]);
        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'qty' => 2]);

        // Check cart has 2
        $cartResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->getJson('/api/cart');
        $cartResponse->assertStatus(200);
        $this->assertEquals(2, $cartResponse->json('items.0.qty'));

        // Add again, should merge
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->postJson('/api/cart/items', [
            'product_id' => $product->id,
            'qty' => 3,
        ]);

        $response->assertStatus(200);

        // Check cart has 5
        $cartResponse = $this->withHeaders(['Authorization' => 'Bearer ' . $token])->getJson('/api/cart');
        $cartResponse->assertStatus(200);
        $this->assertEquals(5, $cartResponse->json('items.0.qty'));
    }
}
