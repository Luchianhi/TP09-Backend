<?php

namespace Tests\Unit;

use App\Models\{Client, Order, OrderItem};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Complément (Partie I) : Tests\TestCase (et non PHPUnit\Framework\TestCase)
// pour démarrer Laravel, et RefreshDatabase sur la base ecommerce_test (phpunit.xml).
class OrderRelationshipTest extends TestCase
{
    use RefreshDatabase;

    // Étape 20 – test d'intégrité des relations
    public function test_order_has_items_and_client()
    {
        $order = Order::factory()
            // Étape 20 : ->has(OrderItem::factory()->count(3))
            // Complément : la relation de Order s'appelle items() (étape 9), on la nomme
            ->has(OrderItem::factory()->count(3), 'items')
            ->create();
        $this->assertInstanceOf(Client::class, $order->client);
        $this->assertCount(3, $order->items);
        $this->assertEquals($order->total_amount, $order->items->sum(function ($item) {
            return $item->unit_price * $item->quantity;
        }));
    }
}
