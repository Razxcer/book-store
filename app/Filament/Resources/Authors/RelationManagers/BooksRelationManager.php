<?php

namespace App\Filament\Resources\Authors\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BooksRelationManager extends RelationManager
{
    protected static string $relationship = 'books';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Название')
                    ->required(),
                TextInput::make('year')
                    ->label('Год издания')
                    ->required()
                    ->numeric(),
                TextInput::make('final_price')
                    ->label('Цена')
                    ->required()
                    ->numeric()
                    ->prefix('₽'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('year')
                    ->label('Год издания')
                    ->numeric(thousandsSeparator: '')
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
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
