<?php

namespace App\Filament\Resources\Authors\RelationManagers;

use App\Filament\Resources\Books\BookResource;
use Filament\Resources\RelationManagers\RelationManager;

class BooksRelationManager extends RelationManager
{
    protected static string $relationship = 'books';

    protected static ?string $relatedResource = BookResource::class;
}
