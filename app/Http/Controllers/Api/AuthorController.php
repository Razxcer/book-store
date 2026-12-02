<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AuthorResource;
use App\Models\Author;
use App\Repositories\AuthorRepository;
use Dedoc\Scramble\Attributes\PathParameter;

class AuthorController extends Controller
{
    public function __construct(
        private readonly AuthorRepository $authorRepository
    ) {
    }

    /**
     * Получить авторов
     *
     * Выводит всех авторов с количеством книг и годом издания последней книги <br/>
     * Пагинация 15 человек
     *
     * @unauthenticated
     */
    public function index()
    {
        $authors = $this->authorRepository->getPaginated(15);

        return AuthorResource::collection($authors);
    }

    /**
     * Получить конкретного автора
     *
     * Выводит конкретного автора с его книгами
     *
     * @unauthenticated
     */
    #[PathParameter('author', example: 1)]
    public function show(Author $author)
    {
        $author = $this->authorRepository->loadDetails($author);

        return AuthorResource::make($author);
    }
}
