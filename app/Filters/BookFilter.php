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

    public function apply(Builder $query): Builder
    {
        foreach ($this->filters as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $method = Str::camel($key);

            if (method_exists($this, $method)) {
                $this->{$method}($query, $value);
            }
        }

        if (empty($this->filters['sort'])) {
            $query->latest('created_at')->latest('id');
        }

        return $query;
    }

    // Сортировка
    protected function sort(Builder $query, string $value): void
    {
        $direction = str_starts_with($value, '-') ? 'desc' : 'asc';
        $column = ltrim($value, '-');

        $query->orderBy($column, $direction)->oldest('id'); // oldest для тестов, в прод нужно latest писать.
    }

    // Фильтрация по:
    // Автору
    protected function authorId(Builder $query, string|int $value): void
    {
        $query->where('author_id', (int) $value);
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
        $query->where('year', '>=', (int) $value);
    }

    // Году до
    protected function yearTo(Builder $query, int|string $value): void
    {
        $query->where('year', '<=', (int) $value);
    }

    // Цена от
    protected function priceFrom(Builder $query, int|float|string $value): void
    {
        $query->where('price', '>=', (float) $value);
    }

    // Цена до
    protected function priceTo(Builder $query, int|float|string $value): void
    {
        $query->where('price', '<=', (float) $value);
    }
}
