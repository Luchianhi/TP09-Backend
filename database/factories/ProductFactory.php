<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition()
    {
        return [
            // Étape 11 : Category::inRandomOrder()->first()->id
            // Complément (Partie I) : crée une catégorie si la base est vide (tests)
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'name' => $this->faker->word(),
            'price' => $this->faker->randomFloat(2,5,200),
            'stock' => $this->faker->numberBetween(0,100),
            'description' => $this->faker->sentence(),
        ];
    }
}
