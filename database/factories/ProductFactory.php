<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            // Prend une catégorie existante, ou en crée une si la table est vide
            'category_id' => Category::inRandomOrder()->value('id') ?? Category::factory(),
            'description' => $this->faker->sentence(),
            'picture' => $this->faker->imageUrl(640, 480),
            'miniature' => $this->faker->imageUrl(200, 200),
            'price' => $this->faker->randomFloat(2, 1, 100),
            'discount' => $this->faker->numberBetween(0, 50),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}
