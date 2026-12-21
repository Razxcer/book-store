<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('Публичный просмотр списка книг возвращает статус 200 и структуру пагинации', function (): void {
    Book::factory(3)->create();

    $response = $this->getJson('/api/v1/books');
    $response->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'price'],
            ],
            'links',
            'meta',
        ]);
});

test('Фильтрация книг по автору возвращает только книги указанного автора', function (): void {
    $targetAuthor = Author::factory()->create();
    $otherAuthor = Author::factory()->create();

    $targetBooks = Book::factory(2)->create(['author_id' => $targetAuthor->id]);
    Book::factory(3)->create(['author_id' => $otherAuthor->id]);

    $response = $this->getJson("/api/v1/books?author_id={$targetAuthor->id}");
    $response->assertOk()
        ->assertJsonCount(2, 'data');

    $returnedIds = collect($response->json('data'))->pluck('id')->all();
    expect($returnedIds)->toEqualCanonicalizing($targetBooks->pluck('id')->all());
});

test('Неавторизованный пользователь не может добавить книгу в избранное', function (): void {
    $book = Book::factory()->create();

    $this->postJson("/api/v1/favorites/{$book->id}")->assertUnauthorized();
});

test('Авторизованный пользователь успешно добавляет книгу в избранное', function (): void {
    $user = User::factory()->create();
    $book = Book::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson("/api/v1/favorites/{$book->id}")->assertSuccessful();

    $this->assertDatabaseHas('favorites', [
        'user_id' => $user->id,
        'book_id' => $book->id,
    ]);
});

test('Сортировка книг по популярности (числу добавлений в избранное)', function (): void {
    $users = User::factory(3)->create();

    $lessPopular = Book::factory()->create();
    $lessPopular->favoritedBy()->attach($users->take(1));

    $mostPopular = Book::factory()->create();
    $mostPopular->favoritedBy()->attach($users->take(3));

    $notPopular = Book::factory()->create();

    // По убыванию
    $responseDesc = $this->getJson('/api/v1/books?sort=-popular')->assertOk();
    expect(collect($responseDesc->json('data'))->pluck('id')->all())
        ->toBe([$mostPopular->id, $lessPopular->id, $notPopular->id]);

    // По возрастанию
    $responseAsc = $this->getJson('/api/v1/books?sort=popular')->assertOk();
    expect(collect($responseAsc->json('data'))->pluck('id')->all())
        ->toBe([$notPopular->id, $lessPopular->id, $mostPopular->id]);
});

test('Сортировка книг по количеству отзывов', function (): void {
    $bookWithOneReview = Book::factory()->create();
    Review::factory()->create(['book_id' => $bookWithOneReview->id]);

    $bookWithThreeReviews = Book::factory()->create();
    Review::factory(3)->create(['book_id' => $bookWithThreeReviews->id]);

    $bookWithoutReviews = Book::factory()->create();

    // По убыванию
    $response = $this->getJson('/api/v1/books?sort=-reviews_count')->assertOk();
    expect(collect($response->json('data'))->pluck('id')->all())
        ->toBe([$bookWithThreeReviews->id, $bookWithOneReview->id, $bookWithoutReviews->id]);

    // По возрастанию
    $response = $this->getJson('/api/v1/books?sort=reviews_count')->assertOk();
    expect(collect($response->json('data'))->pluck('id')->all())
        ->toBe([$bookWithoutReviews->id, $bookWithOneReview->id, $bookWithThreeReviews->id]);
});

test('Сортировка по рейтингу', function (): void {
    $lowRatedBook = Book::factory()->create();
    Review::factory()->create(['book_id' => $lowRatedBook->id, 'rating' => 2]);

    $highRatedBook = Book::factory()->create();
    Review::factory()->create(['book_id' => $highRatedBook->id, 'rating' => 5]);

    $unratedBook = Book::factory()->create();

    // По убыванию
    $descIds = collect($this->getJson('/api/v1/books?sort=-rating')->assertOk()->json('data'))
        ->pluck('id')
        ->all();
    expect($descIds)->toBe([$highRatedBook->id, $lowRatedBook->id, $unratedBook->id]);

    // По возрастанию
    $ascIds = collect($this->getJson('/api/v1/books?sort=rating')->assertOk()->json('data'))
        ->pluck('id')
        ->all();
    expect($ascIds)->toBe([$lowRatedBook->id, $highRatedBook->id, $unratedBook->id]);
});
