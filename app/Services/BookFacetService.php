<?php

namespace App\Services;

use App\Filters\BookFilter;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class BookFacetService
{
    private const COVER_LABELS = [
        'hard' => 'Твёрдая обложка',
        'soft' => 'Мягкая обложка',
    ];

    private const LANGUAGE_LABELS = [
        'ru' => 'Русский',
        'en' => 'Английский',
    ];

    public function __construct(
        private readonly BookFilter $bookFilter,
    ) {
    }

    public function getFacets(array $filters): array
    {
        return [
            $this->buildGenreFacet($filters),
            $this->buildAuthorFacet($filters),
            $this->buildPublisherFacet($filters),
            $this->buildColumnFacet($filters, 'cover_type', 'Тип обложки', self::COVER_LABELS),
            $this->buildColumnFacet($filters, 'language', 'Язык', self::LANGUAGE_LABELS),
            $this->buildColumnFacet($filters, 'age_rating', 'Возрастное ограничение'),
            $this->buildRangeFacet($filters, 'price', 'Цена', ['price_from', 'price_to']),
            $this->buildRangeFacet($filters, 'year', 'Год издания', ['year_from', 'year_to']),
        ];
    }

    private function baseQuery(array $filters, array $except): Builder
    {
        $filter = new BookFilter($filters);

        return $filter->apply(Book::query(), [...$except, 'sort']);
    }

    private function buildGenreFacet(array $filters): array
    {
        $bookIdsSub = $this->baseQuery($filters, ['genre_id'])->select('books.id');

        $rows = DB::table('genres')
            ->join('book_genre', 'genres.id', '=', 'book_genre.genre_id')
            ->whereIn('book_genre.book_id', $bookIdsSub)
            ->select('genres.id as value', 'genres.name as title', DB::raw('COUNT(DISTINCT book_genre.book_id) as count'))
            ->groupBy('genres.id', 'genres.name')
            ->orderBy('genres.name')
            ->get();

        return [
            'code' => 'genre_id',
            'title' => 'Жанр',
            'values' => $rows->map(fn(object $row): array => [
                'value' => (int) $row->value,
                'title' => (string) $row->title,
                'count' => (int) $row->count,
            ])->all(),
        ];
    }

    private function buildAuthorFacet(array $filters): array
    {
        $rows = $this->baseQuery($filters, ['author_id'])
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->select(
                'authors.id as value',
                DB::raw("TRIM(CONCAT(authors.first_name, ' ', authors.second_name)) as title"),
                DB::raw('COUNT(books.id) as count'),
            )
            ->groupBy('authors.id', 'authors.first_name', 'authors.second_name')
            ->orderBy('authors.second_name')
            ->get();

        return [
            'code' => 'author_id',
            'title' => 'Автор',
            'values' => $rows->map(fn(object $row): array => [
                'value' => (int) $row->value,
                'title' => (string) $row->title,
                'count' => (int) $row->count,
            ])->all(),
        ];
    }

    private function buildPublisherFacet(array $filters): array
    {
        $rows = $this->baseQuery($filters, ['publisher_id'])
            ->join('publishers', 'books.publisher_id', '=', 'publishers.id')
            ->select('publishers.id as value', 'publishers.name as title', DB::raw('COUNT(books.id) as count'))
            ->groupBy('publishers.id', 'publishers.name')
            ->orderBy('publishers.name')
            ->get();

        return [
            'code' => 'publisher_id',
            'title' => 'Издательство',
            'values' => $rows->map(fn(object $row): array => [
                'value' => (int) $row->value,
                'title' => (string) $row->title,
                'count' => (int) $row->count,
            ])->all(),
        ];
    }

    private function buildColumnFacet(array $filters, string $column, string $title, array $labels = []): array
    {
        $rows = $this->baseQuery($filters, [$column])
            ->whereNotNull("books.{$column}")
            ->select("books.{$column} as value", DB::raw('COUNT(*) as count'))
            ->groupBy("books.{$column}")
            ->orderBy("books.{$column}")
            ->get();

        return [
            'code' => $column,
            'title' => $title,
            'values' => $rows->map(function (object $row) use ($labels): array {
                $val = (string) $row->value;

                return [
                    'value' => $val,
                    'title' => $labels[$val] ?? $val,
                    'count' => (int) $row->count,
                ];
            })->all(),
        ];
    }

    private function buildRangeFacet(array $filters, string $column, string $title, array $exceptKeys): array
    {
        $stats = $this->baseQuery($filters, $exceptKeys)
            ->selectRaw("MIN(books.{$column}) as min_val, MAX(books.{$column}) as max_val")
            ->toBase()
            ->first();

        return [
            'code' => $column,
            'title' => $title,
            'min' => $stats?->min_val !== null ? (int) $stats->min_val : null,
            'max' => $stats?->max_val !== null ? (int) $stats->max_val : null,
        ];
    }
}
