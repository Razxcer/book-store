<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('covers')
                    ->label('Обложки')
                    ->collection('covers')
                    ->limit(1),

                TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('year')
                    ->label('Год издания')
                    ->numeric(thousandsSeparator: '')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('author.second_name')
                    ->label('Автор')
                    ->formatStateUsing(fn($record) => "{$record->author->second_name} {$record->author->first_name}")
                    ->searchable()
                    ->sortable(),

                TextColumn::make('price')
                    ->label('Цена без скидки')
                    ->money('RUB', locale: 'ru')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('final_price')
                    ->label('Цена со скидкой')
                    ->money('RUB', locale: 'ru')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('discount')
                    ->label('Скидка (%)')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('author_id')
                    ->label('Автор')
                    ->relationship('author', 'second_name')
                    ->getOptionLabelFromRecordUsing(fn($record): string => "{$record->second_name} {$record->first_name}")
                    ->searchable(['first_name', 'second_name'])
                    ->preload(),

                SelectFilter::make('genres')
                    ->label('Жанр')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload(),

                Filter::make('price')
                    ->label('Диапазон цен')
                    ->form([
                        TextInput::make('price_from')->label('Цена от')->numeric(),
                        TextInput::make('price_to')->label('Цена до')->numeric(),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['price_from'], fn(Builder $q, $val) => $q->where('price', '>=', $val))
                            ->when($data['price_to'], fn(Builder $q, $val) => $q->where('price', '<=', $val));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
