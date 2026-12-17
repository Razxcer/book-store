<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                SpatieMediaLibraryImageEntry::make('covers')
                    ->label('Обложки')
                    ->collection('covers')
                    ->columnSpanFull(),

                TextEntry::make('title')
                    ->label('Название'),

                TextEntry::make('reviews_avg_rating')
                    ->label('Средний рейтинг')
                    ->state(function ($record) {
                        $avg = $record->reviews()->avg('rating');

                        if ($avg === null) {
                            return 'Нет отзывов';
                        }

                        return number_format((float) $avg, 1) . '/5';
                    }),

                TextEntry::make('genres.name')
                    ->label('Жанры')
                    ->badge(),

                TextEntry::make('description')
                    ->label('Описание')
                    ->columnSpanFull(),
            ]);
    }
}
