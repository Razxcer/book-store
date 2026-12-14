<?php

namespace App\Filament\Resources\Authors\Pages;

use App\Filament\Resources\Authors\AuthorResource;
use App\Models\Author;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditAuthor extends EditRecord
{
    protected static string $resource = AuthorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->before(function (DeleteAction $action, Author $author): void {
                if ($author->books()->exists()) {
                    Notification::make()
                        ->danger()
                        ->title('Удаление невозможно')
                        ->body('Невозможно удалить автора у которого есть книги')
                        ->send();

                    $action->cancel();
                }
            }),
        ];
    }
}
