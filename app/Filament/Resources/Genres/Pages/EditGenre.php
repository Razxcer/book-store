<?php

namespace App\Filament\Resources\Genres\Pages;

use App\Filament\Resources\Genres\GenreResource;
use App\Models\Genre;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGenre extends EditRecord
{
    protected static string $resource = GenreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->before(function (DeleteAction $action, Genre $record): void {
                if ($record->books()->exists()) {
                    Notification::make()
                        ->danger()
                        ->title('Удаление невозможно')
                        ->body('Нельзя удалить жанр, к которому привязанны книги. Сначала отвяжите все книги от этого жанра.')
                        ->send();

                    $action->cancel();
                }
            }),
        ];
    }
}
