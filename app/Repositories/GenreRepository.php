<?php

namespace App\Repositories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class GenreRepository
{
    public function getAllWithBooksCount(): Collection
    {
        $countsSub = DB::table('book_genre')
            ->select('genre_id', DB::raw('COUNT(*) as books_count'))
            ->groupBy('genre_id');

        return Genre::query()
            ->leftJoinSub($countsSub, 'counts', 'genres.id', '=', 'counts.genre_id')
            ->select('genres.*', DB::raw('COALESCE(counts.books_count, 0) as books_count'))
            ->orderBy('genres.name')
            ->get();
    }

    public function showWithBooksCount(Genre $genre): Genre
    {
        return $genre->loadCount('books');
    }
}
