<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Naam van het product
                TextColumn::make('name')
                    ->label('Naam')
                    ->searchable()
                    ->sortable(),

                // Slug
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Categorie relatie
                TextColumn::make('category.name')
                    ->label('Categorie')
                    ->searchable()
                    ->sortable(),

                // Maker relatie
                TextColumn::make('user.name')
                    ->label('Maker')
                    ->searchable()
                    ->sortable(),

                // Prijs
                TextColumn::make('price')
                    ->label('Prijs')
                    ->money('EUR')
                    ->sortable(),

                // Status
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),

                // Aangemaakt op
                TextColumn::make('created_at')
                    ->label('Aangemaakt')
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}