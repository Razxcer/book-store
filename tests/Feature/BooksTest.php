<?php

use App\Models\Author;
use App\Models\Book;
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
