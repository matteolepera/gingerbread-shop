<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'name' => fake()->words(3, true),
            'summary' => fake()->text(120),
            'description' => fake()->paragraph(),
            'price_cents' => fake()->numberBetween(300, 3000),
            'weight_grams' => fake()->numberBetween(50, 800),
            'ingredients' => 'Farina di frumento, miele, burro, zenzero',
            'allergens' => ['glutine', 'latte'],
            'stock' => 10,
            'image_path' => null,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function outOfStock(): static
    {
        return $this->state(['stock' => 0]);
    }
}
