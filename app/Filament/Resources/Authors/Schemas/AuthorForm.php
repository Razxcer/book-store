<?php

namespace App\Filament\Resources\Authors\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label('Имя')
                    ->required()
                    ->string()
                    ->maxLength(255),

                TextInput::make('second_name')
                    ->label('Фамилия')
                    ->required()
                    ->string()
                    ->maxLength(255),

                TextInput::make('third_name')
                    ->label('Отчество (при наличии)')
                    ->string()
                    ->maxLength(255),

                DatePicker::make('birth_date')
                    ->label('Дата рождения'),

                Textarea::make('bio')
                    ->label('Биография')
                    ->columnSpanFull(),

                SpatieMediaLibraryFileUpload::make('avatar')
                    ->label('Аватар')
                    ->collection('avatar')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->avatar()
                    ->maxSize(2048),
            ]);
    }
}
