<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rating' => fake('ru_RU')->numberBetween(1, 5),
            'comment' => fake('ru_RU')->paragraph(3),
            'advantages' => fake('ru_RU')->sentence(6),
            'disadvantages' => fake('ru_RU')->sentence(6),
            'is_anonymous' => fake('ru_RU')->boolean(20),
            'book_id' => Book::factory(),
            'user_id' => User::factory(),
        ];
    }
}
