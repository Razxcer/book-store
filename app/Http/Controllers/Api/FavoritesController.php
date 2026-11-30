<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BookResource;
use App\Models\Book;
use App\Repositories\FavoriteRepository;
use App\Services\FavoriteService;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function __construct(
        private readonly FavoriteRepository $favoriteRepository,
        private readonly FavoriteService $favoriteService
    ) {
    }

    /**
     * Выводит все книги что в избранном
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $favorites = $this->favoriteRepository->getPaginated($user, 10);

        return BookResource::collection($favorites);
    }

    /**
     * Добавляет в избранное
     */
    public function store(Request $request, Book $book)
    {
        $user = $request->user();
        $this->favoriteService->addToFavorite($user, $book);

        return response()->json([
            'message' => 'Успешно добавленно в избранное',
        ]);
    }

    /**
     * Удаляет из избранного
     */
    public function destroy(Request $request, Book $book)
    {
        $user = $request->user();
        $this->favoriteService->removeFromFavorite($user, $book);

        return response()->json([
            'message' => 'Успешно удалено из избранного',
        ]);
    }

    /**
     * Чистит избранное полностью
     */
    public function destroyAll(Request $request)
    {
        $user = $request->user();
        $this->favoriteService->clearFavorites($user);

        return response()->json([
            'message' => 'Успешно, список избранного пуст',
        ]);
    }
}
