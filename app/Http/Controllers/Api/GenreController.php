<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\GenreResource;
use App\Models\Genre;
use App\Repositories\GenreRepository;
use Dedoc\Scramble\Attributes\PathParameter;

class GenreController extends Controller
{
    public function __construct(
        protected readonly GenreRepository $genreRepository,

    ) {
    }

    /**
     * Получить жанры
     *
     * Отдаёт жанры с количеством книг в каждом жанре
     *
     * @unauthenticated
     */
    public function index()
    {
        $genres = $this->genreRepository->getAllWithBooksCount();

        return GenreResource::collection($genres);
    }

    /**
     * Получить жанр
     *
     * Отдаёт жанр с количеством книг в этом жанре
     *
     * @unauthenticated
     */
    #[PathParameter('genre', example: 'fantastika')]
    public function show(Genre $genre)
    {
        $result = $this->genreRepository->showWithBooksCount($genre);

        return GenreResource::make($result);
    }
}
