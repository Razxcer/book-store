<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FavoriteRepository
{
    public function getPaginated(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->favoriteBooks()
            ->with(['author', 'genres', 'media'])
            ->paginate($perPage);
    }
}
