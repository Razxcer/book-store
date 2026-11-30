<?php

namespace App\Repositories;

use App\Filters\BookFilter;
use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class BookRepository
{
    public function getFiltredPaginated(BookFilter $filter, int $perPage = 15): LengthAwarePaginator
    {
        $query = Book::query()->with(['author', 'genres']);

        return $filter->apply($query)->paginate($perPage);
    }

    public function loadDetails(Book $book): Book
    {
        return $book->load(['author', 'genres']);
    }
}
