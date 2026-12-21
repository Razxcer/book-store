<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class BookFilter
{
    public function __construct(
        private readonly array $filters
    ) {
    }

    public function apply(Builder $query, array $except = []): Builder
    {
        foreach ($this->filters as $key => $value) {
            if (in_array($key, $except, true) || $value === null || $value === '') {
                continue;
            }

            $method = Str::camel($key);

            if (method_exists($this, $method)) {
                $this->{$method}($query, $value);
            }
        }

        if (!in_array('sort', $except) && empty($this->filters['sort'])) {
            $query->latest('books.created_at')->latest('books.id');
        }

        return $query;
    }

    // Сортировка
    protected function sort(Builder $query, string $value): void
    {
        $direction = str_starts_with($value, '-') ? 'desc' : 'asc';
        $column = ltrim($value, '-');

        match ($column) {
            'popular' => $query
                ->withCount('favoritesByUsers')
                ->orderBy('favorited_by_users_count', $direction)
                ->latest('books.id'),

            'reviews_count' => $query
                ->withCount('reviews')
                ->orderBy('reviews_count', $direction)
                ->latest('books.id'),

            'rating' => $query
                ->withAvg('reviews', 'rating')
                ->orderByRaw("reviews_avg_rating {$direction} NULLS LAST")
                ->latest('books.id'),

            default => $query
                ->orderBy("books.{$column}", $direction)
                ->latest('books.id'),
        };
    }

    // Фильтрация по:

    // Автору
    protected function authorId(Builder $query, string|int $value): void
    {
        $query->where('books.author_id', (int) $value);
    }

    // Жанру
    protected function genreId(Builder $query, int|string $value): void
    {
        $query->whereHas('genres', function (Builder $q) use ($value): void {
            $q->where('genres.id', (int) $value);
        });
    }

    // Году от
    protected function yearFrom(Builder $query, int|string $value): void
    {
        $query->where('books.year', '>=', (int) $value);
    }

    // Году до
    protected function yearTo(Builder $query, int|string $value): void
    {
        $query->where('books.year', '<=', (int) $value);
    }

    // Цена от
    protected function priceFrom(Builder $query, int|float|string $value): void
    {
        $query->where('books.price', '>=', (float) $value);
    }

    // Цена до
    protected function priceTo(Builder $query, int|float|string $value): void
    {
        $query->where('books.price', '<=', (float) $value);
    }

    // Издательству
    protected function publisherId(Builder $query, int|string $value): void
    {
        $query->where('books.publisher_id', (int) $value);
    }

    // Типу обложки
    protected function coverType(Builder $query, string $value): void
    {
        $query->where('books.cover_type', $value);
    }

    // Языку
    protected function language(Builder $query, string $value): void
    {
        $query->where('books.language', $value);
    }

    // Возрастному ограничению
    protected function ageRating(Builder $query, string $value): void
    {
        $query->where('books.age_rating', $value);
    }
}
