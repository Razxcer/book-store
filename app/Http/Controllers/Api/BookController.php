<?php

namespace App\Http\Controllers\Api;

use App\Filters\BookFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Book\GetBooksRequest;
use App\Http\Resources\Api\BookResource;
use App\Models\Book;
use App\Repositories\BookRepository;
use App\Services\BookService;
use Dedoc\Scramble\Attributes\PathParameter;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService,
        private readonly BookRepository $bookRepository
    ) {
    }

    /**
     * Получить список книг
     *
     * Выводит список книг <br/>
     * Сортировка по: <b>дате создания, году издания, цене </b> <br/>
     * Фильтрация по: <b>автору, жанру, году издания, цене</b>
     *
     * @unauthenticated
     */
    public function index(GetBooksRequest $request)
    {
        $user = $request->user('sanctum');
        $validated = $request->validated();
        $filter = new BookFilter($validated);
        $books = $this->bookRepository->getFiltredPaginated($filter, $user, 15);

        return BookResource::collection($books);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Получить всю инфу про книгу
     *
     * Выводит полную информацию про книгу, её автора и список её жанров
     *
     * @unauthenticated
     */
    #[PathParameter('book', example: 1)]
    public function show(Request $request, Book $book)
    {
        $user = $request->user('sanctum');
        $book = $this->bookRepository->loadDetails($book, $user);

        return BookResource::make($book);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
