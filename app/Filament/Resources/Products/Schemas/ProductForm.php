<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            // Productnaam
            TextInput::make('name')
                ->label('Naam')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true),

            // Slug
            // Voor nu handmatig zichtbaar laten.
            // Later kun je dit automatisch laten vullen vanuit name.
            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // Beschrijving
            Textarea::make('description')
                ->label('Beschrijving')
                ->rows(5)
                ->required()
                ->columnSpanFull(),

            // Prijs
            TextInput::make('price')
                ->label('Prijs')
                ->numeric()
                ->required()
                ->minValue(0),

            // Status
            Select::make('status')
                ->label('Status')
                ->options([
                    'draft' => 'Draft',
                    'active' => 'Active',
                    'hidden' => 'Hidden',
                ])
                ->required()
                ->default('active'),

            // Categorie relatie
            // Gebruikt category->name als label in dropdown
            Select::make('category_id')
                ->label('Categorie')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->nullable(),

            // User relatie
            // Laat zien aan welke user het product gekoppeld is
            Select::make('user_id')
                ->label('Maker')
                ->relationship('user', 'name')
                ->searchable()
                ->preload()
                ->required(),
        ]);
    }
}