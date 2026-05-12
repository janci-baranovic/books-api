<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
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
        return [
            'title' => fake()->word(),
            'author' => fake()->name(),
            'publish_year' => fake()->year(),
            'genre' => fake()->word(),
            'description' => fake()->paragraph(),
            'user_id' => User::factory(),
        ];
    }
}
