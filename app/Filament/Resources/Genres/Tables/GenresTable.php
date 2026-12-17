<?php

namespace App\Filament\Resources\Genres\Tables;

use App\Models\Genre;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class GenresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->before(function (DeleteAction $action, Genre $record): void {
                    if ($record->books()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('Удаление невозможно')
                            ->body('Нельзя удалить жанр, к которому привязаны книги. Сначала отвяжите все книги от этого жанра.')
                            ->send();

                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->before(function (DeleteBulkAction $action, Collection $records): void {
                        $hasBooks = Genre::query()
                            ->whereKey($records->modelKeys())
                            ->whereHas('books')
                            ->exists();

                        if ($hasBooks) {
                            Notification::make()
                                ->danger()
                                ->title('Удаление невозможно')
                                ->body('Среди выбранных жанров есть те, к которым привязаны книги. Сначала отвяжите книги.')
                                ->send();

                            $action->cancel();
                        }
                    }),
            ]);

    }
}
