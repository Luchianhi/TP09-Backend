<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition()
    {
        return [
            'client_id' => Client::factory(),
            'total_amount' => 0,
            'status' => 'pending',
        ];
    }

    // Complément (Partie I) : total recalculé à partir des lignes après création
    public function configure()
    {
        return $this->afterCreating(function (Order $order) {
            $order->update([
                'total_amount' => $order->items()->get()
                    ->sum(fn ($i) => $i->unit_price * $i->quantity),
            ]);
        });
    }
}
