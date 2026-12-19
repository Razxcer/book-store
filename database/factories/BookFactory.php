<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use App\Models\Publisher;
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
            'title' => fake('ru_RU')->sentence(3),
            'description' => fake('ru_RU')->paragraph(3),
            'year' => fake('ru_RU')->year(),
            'price' => fake('ru_RU')->randomFloat(2, 300, 7000),
            'discount' => fake('ru_RU')->numberBetween(5, 55),
            'cover_type' => fake('ru_RU')->randomElement(['hard', 'soft']),
            'language' => fake('ru_RU')->randomElement(['ru', 'en']),
            'age_rating' => fake('ru_RU')->randomElement(['0+', '6+', '12+', '16+', '18+']),
            'author_id' => Author::factory(),
            'publisher_id' => Publisher::factory(),
        ];
    }

    public function withCovers()
    {
        return $this->afterCreating(function (Book $book): void {
            $stubPath = database_path('seeders/stubs/book_placeholder_cover.png');
            $stubPath2 = database_path('seeders/stubs/book_placeholder_real.png');

            if (file_exists($stubPath)) {
                $book->addMedia($stubPath)
                    ->preservingOriginal()
                    ->toMediaCollection('covers');
            }
            if (file_exists($stubPath2)) {
                $book->addMedia($stubPath2)
                    ->preservingOriginal()
                    ->toMediaCollection('covers');
            }

        });
    }
}
