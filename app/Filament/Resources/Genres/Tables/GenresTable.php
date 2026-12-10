<?php

namespace App\Filament\Resources\Genres\Tables;

use App\Models\Genre;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GenresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Навзание')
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
                            ->body('Нельзя удалить жанр, к которому привязанны книги. Сначала отвяжите все книги от этого жанра.')
                            ->send();

                        $action->cancel();
                    }
                }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->before(function (DeleteAction $action, Genre $record): void {
                        if ($record->books()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Удаление невозможно')
                                ->body('Нельзя удалить жанр, к которому привязанны книги. Сначала отвяжите все книги от этого жанра.')
                                ->send();

                            $action->cancel();
                        }
                    }),
                ]),
            ]);
    }
}
