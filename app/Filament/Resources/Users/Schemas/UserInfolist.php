<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('first_name')->label('Имя'),
                TextEntry::make('last_name')->label('Фамилия'),
                TextEntry::make('email')->label('Email')->placeholder('Не указан'),
                TextEntry::make('phone')->label('Телефон')->placeholder('Не указан'),
                TextEntry::make('created_at')->label('Дата регистрации')->dateTime('d.m.Y H:i'),
            ]);
    }
}
