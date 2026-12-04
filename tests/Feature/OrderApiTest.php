<?php

namespace Tests\Feature;

use App\Models\{Client, Product};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Complément : équivalent automatisé des tests Postman de l'étape 19
class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_is_created_with_transaction()
    {
        $client = Client::factory()->create();
        $p1 = Product::factory()->create(['price' => 10]);
        $p2 = Product::factory()->create(['price' => 25]);

        $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [
                ['product_id' => $p1->id, 'quantity' => 2],
                ['product_id' => $p2->id, 'quantity' => 1],
            ],
        ])->assertStatus(201)
          ->assertJson(['message' => 'Order created successfully']);

        $this->assertDatabaseHas('orders', ['client_id' => $client->id, 'total_amount' => 45]);
        $this->assertDatabaseCount('order_items', 2);
    }

    public function test_order_without_items_is_rejected()
    {
        $client = Client::factory()->create();

        $this->postJson('/api/orders', ['client_id' => $client->id, 'items' => []])
             ->assertStatus(422)
             ->assertJsonValidationErrors('items');
    }
}
