<?php

namespace App\Filament\Resources\Authors\Tables;

use App\Models\Author;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class AuthorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->label('Аватар')
                    ->collection('avatar'),

                TextColumn::make('full_name')
                    ->label('ФИО'),

                TextColumn::make('second_name')
                    ->label('Фамилия')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('birth_date')
                    ->label('Дата рождения')
                    ->date('d.m.Y')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, Author $author): void {
                        if ($author->books()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Удаление невозможно')
                                ->body('Невозможно удалить автора, у которого есть книги')
                                ->send();

                            $action->cancel();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->before(function (DeleteBulkAction $action, Collection $records): void {
                        $hasBooks = Author::query()
                            ->whereKey($records->modelKeys())
                            ->whereHas('books')
                            ->exists();

                        if ($hasBooks) {
                            Notification::make()
                                ->danger()
                                ->title('Удаление невозможно')
                                ->body('Среди выбранных авторов есть те, к которым привязаны книги. Сначала отвяжите книги.')
                                ->send();

                            $action->cancel();
                        }
                    }),
                ]),
            ]);
    }
}
