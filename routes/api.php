<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\FavoritesController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->group(function (): void {

    // Авторизация
    Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function (): void {
        Route::post('/send-code', 'sendCode')->middleware('throttle:send-code')->name('send-code');
        Route::post('/verify-code', 'verifyCode')->name('verify-code');
        Route::post('/logout', 'logout')->middleware('auth:sanctum')->name('logout');
    });

    // Профиль
    Route::middleware('auth:sanctum')->name('profile.')->controller(ProfileController::class)->group(function (): void {
        Route::get('/profile', 'show')->name('show');
        Route::put('/profile', 'update')->name('update');
    });

    // Жанры
    Route::controller(GenreController::class)->name('genre.')->group(function (): void {
        Route::get('/genres', 'index')->name('index');
        Route::get('/genres/{genre:slug}', 'show')->name('show');
    });

    // Авторы
    Route::controller(AuthorController::class)->group(function (): void {
        Route::get('/authors', 'index');
        Route::get('/authors/{author}', 'show');
    });

    // Книги
    Route::controller(BookController::class)->group(function (): void {
        Route::get('/books', 'index');
        Route::get('/books/filters', 'filters');
        Route::get('/books/{book}', 'show');
    });

    // Избранное
    Route::middleware('auth:sanctum')->name('favorites.')->controller(FavoritesController::class)->group(function (): void {
        Route::get('/favorites', 'index');
        Route::post('/favorites/{book}', 'store');
        Route::delete('/favorites/{book}', 'destroy');
        Route::delete('/favorites', 'destroyAll');
    });

    // Отзывы
    Route::controller(ReviewController::class)->group(function (): void {
        Route::get('/books/{book}/reviews', 'index');
        Route::post('/books/{book}/reviews', 'store')->middleware('auth:sanctum');
        Route::post('/reviews/{review}/vote', 'vote')->middleware('auth:sanctum');
    });

});
