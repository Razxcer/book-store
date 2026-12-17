<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Название книги')
                    ->required()
                    ->maxLength(255),

                Select::make('author_id')
                    ->label('Автор')
                    ->relationship('author', 'second_name')
                    ->getOptionLabelFromRecordUsing(fn($record): string => "{$record->second_name} {$record->first_name}")
                    ->searchable(['first_name', 'second_name'])
                    ->preload()
                    ->required(),

                Select::make('genres')
                    ->label('Жанры')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->required(),

                TextInput::make('price')
                    ->label('Цена')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('₽')
                    ->required(),

                TextInput::make('discount')
                    ->label('Скидка (%)')
                    ->integer()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0),

                TextInput::make('year')
                    ->label('Год издания')
                    ->required()
                    ->integer()
                    ->minValue(1000)
                    ->maxValue((int) date('Y')),

                Textarea::make('description')
                    ->required()
                    ->label('Описание')
                    ->rows(5)
                    ->columnSpanFull(),

                SpatieMediaLibraryFileUpload::make('covers')
                    ->label('Обложки')
                    ->collection('covers')
                    ->maxSize(2048)
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->multiple()
                    ->reorderable()
                    ->maxFiles(5)
                    ->columnSpanFull(),
            ]);
    }
}
