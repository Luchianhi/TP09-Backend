<?php

namespace Database\Seeders;

use App\Models\{Category, Product, Client, Order, OrderItem};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Category::factory(5)->create();
        Product::factory(30)->create();
        Client::factory(10)->create();

        // Le total de chaque commande est recalculé par OrderFactory::configure()
        Order::factory(15)
            ->recycle(Client::all())
            ->has(OrderItem::factory()->count(3), 'items')
            ->create();
    }
}
