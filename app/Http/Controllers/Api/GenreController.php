<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\GenreResource;
use App\Repositories\GenreRepository;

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
}
