<?php

namespace App\Filament\Resources\Books\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $navigationLabel = 'Отзывы';

    protected static ?string $modelLabel = 'Отзыв';

    protected static ?string $pluralModelLabel = 'Отзывы';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('comment')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('comment')
            ->columns([
                TextColumn::make('rating')
                    ->label('Оценка')
                    ->sortable(),

                TextColumn::make('comment')
                    ->label('Текст')
                    ->searchable(),

                TextColumn::make('advantages')
                    ->label('Плюсы')
                    ->searchable(),

                TextColumn::make('disadvantages')
                    ->label('Минусы')
                    ->searchable(),

                TextColumn::make('user.last_name')
                    ->label('Автор')
                    ->formatStateUsing(fn($record) => "{$record->user->last_name} {$record->user->first_name}")
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])
            ->recordActions([
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
