<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 20);
        return [
            'author_id' => Author::factory(),
            'title' => fake()->sentence(3),
            'quantity' => $quantity,
            'price' => fake()->randomFloat(2, 1, 75),
            'rating' => fake()->randomFloat(1, 1, 10),
            'publish_date' => fake()->date('Y-m-d'),
            'cover' => fake()->imageUrl(),
            'available' => fake()->numberBetween(1, $quantity),
            'description' => fake()->paragraph(),

        ];
    }
}
