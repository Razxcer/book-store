<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;

class FavoriteService
{
    public function addToFavorite(User $user, Book $book): void
    {
        $user->favoriteBooks()->syncWithoutDetaching([$book->id]);
    }

    public function removeFromFavorite(User $user, Book $book): void
    {
        $user->favoriteBooks()->detach($book->id);
    }

    public function clearFavorites(User $user): void
    {
        $user->favoriteBooks()->detach();
    }
}
