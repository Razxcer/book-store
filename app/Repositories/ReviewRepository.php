<?php

namespace App\Repositories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder;

class ReviewRepository
{
    public function getAll(Book $book, array $filter = []): Collection
    {
        $column = 'created_at';
        $direction = 'desc';

        if (isset($filter['sort'])) {
            $value = (string) $filter['sort'];
            $direction = str_starts_with($value, '-') ? 'desc' : 'asc';
            $column = ltrim((string) $value, '-');
        }

        return $book->reviews()
            ->with(['user'])
            ->select('reviews.*')
            ->selectSub(function (Builder $query): void {
                $query->from('review_votes')
                    ->selectRaw('COALESCE(SUM(CASE WHEN is_useful THEN 1 ELSE -1 END), 0)')
                    ->whereColumn('review_votes.review_id', 'reviews.id');
            }, 'helpfulness')
            ->orderBy($column, $direction)
            ->latest('reviews.id')
            ->get();
    }
}
