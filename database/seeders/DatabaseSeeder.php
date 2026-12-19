<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\Publisher;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::disableQueryLog();

        $authorsCount = 2000;
        $usersCount = 500;
        $booksCount = 100000;
        $chunkSize = 2000;
        $now = now()->toDateTimeString();

        // Жанры, Авторы, Пользователи, Издательства
        $genres = Genre::factory(10)->create();
        $authors = Author::factory($authorsCount)->create();
        $users = User::factory($usersCount)->create();
        $pubs = Publisher::factory(50)->create();

        $authorIds = $authors->pluck('id')->all();
        $genreIds = $genres->pluck('id')->all();
        $userIds = $users->pluck('id')->all();
        $pubIds = $pubs->pluck('id')->all();
        $flippedGenreIds = array_flip($genreIds);

        // Создание книг по 2000
        for ($i = 0; $i < $booksCount; $i += $chunkSize) {
            $count = min($chunkSize, $booksCount - $i);

            $booksData = Book::factory($count)
                ->make([
                    'author_id' => fn() => $authorIds[array_rand($authorIds)],
                    'publisher_id' => fn() => $pubIds[array_rand($pubIds)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
                ->map(fn(Book $book): array => $book->getAttributes())
                ->all();

            Book::insert($booksData);
        }

        // Добавление жанров к книгам
        $pivotGenres = [];
        $allBookIds = Book::query()->pluck('id');

        foreach ($allBookIds as $bookId) {
            $randomGenres = (array) array_rand(array_flip($genreIds), rand(1, 3));

            foreach ($randomGenres as $genreId) {
                $pivotGenres[] = [
                    'book_id' => $bookId,
                    'genre_id' => $genreId,
                ];
            }

            if (count($pivotGenres) >= 5000) {
                DB::table('book_genre')->insert($pivotGenres);
                $pivotGenres = [];
            }
        }

        if ($pivotGenres !== []) {
            DB::table('book_genre')->insert($pivotGenres);
        }

        // Добаление отзывов к книгам
        $reviewTemplate = Review::factory()->make()->getAttributes();
        $reviewsBatch = [];
        $userCount = count($userIds);

        foreach ($allBookIds as $bookId) {
            $randomUserKeys = (array) array_rand($userIds, min(3, $userCount));

            foreach ($randomUserKeys as $key) {
                $reviewsBatch[] = [
                    'book_id' => $bookId,
                    'user_id' => $userIds[$key],
                    'rating' => rand(1, 5),
                    'comment' => $reviewTemplate['comment'],
                    'advantages' => rand(0, 1) ? $reviewTemplate['advantages'] : null,
                    'disadvantages' => rand(0, 1) ? $reviewTemplate['disadvantages'] : null,
                    'is_anonymous' => (bool) rand(0, 1),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (count($reviewsBatch) >= 3000) {
                Review::insert($reviewsBatch);
                $reviewsBatch = [];
            }
        }

        if ($reviewsBatch !== []) {
            Review::insert($reviewsBatch);
        }

        // Добавление оценки полезности отзывов
        $sampleReviews = Review::query()->limit(5000)->get(['id', 'user_id']);
        $votesBatch = [];

        foreach ($sampleReviews as $review) {
            $randomVoterKeys = (array) array_rand($userIds, min(4, $userCount));

            foreach ($randomVoterKeys as $key) {
                $voterId = $userIds[$key];

                if ($voterId === $review->user_id) {
                    continue;
                }

                $votesBatch[] = [
                    'review_id' => $review->id,
                    'user_id' => $voterId,
                    'is_useful' => (bool) rand(0, 1),
                ];
            }

            if (count($votesBatch) >= 5000) {
                DB::table('review_votes')->insert($votesBatch);
                $votesBatch = [];
            }
        }

        if ($votesBatch !== []) {
            DB::table('review_votes')->insert($votesBatch);
        }

        $this->call(AdminSeeder::class);
    }
}
