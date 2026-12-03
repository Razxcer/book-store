<?php

namespace App\Repositories;

use App\Filters\BookFilter;
use App\Models\Book;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final readonly class BookRepository
{
    public function getFiltredPaginated(BookFilter $filter, ?User $user = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Book::query()
            ->with(['author.media', 'genres', 'media'])
            ->when($user !== null, function (Builder $q) use ($user) {
                $q->withExists([
                    'favoritedByUsers as is_favorite' => fn(Builder $q) => $q->where('users.id', $user->id),
                ]);
            });

        return $filter->apply($query)->paginate($perPage);
    }

    public function loadDetails(Book $book, ?User $user = null): Book
    {
        $book->load(['author.media', 'genres', 'media']);

        if ($user !== null) {
            $book->loadExists(['favoritedByUsers as is_favorite' => fn(Builder $q) => $q->where('users.id', $user->id)]);
        }

        return $book;
    }
}
