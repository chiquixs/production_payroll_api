<?php

namespace App\Filament\Resources\WorkCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Category Name')
                    ->placeholder('e.g. Packing')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true)
                    ->autofocus(),

                Textarea::make('description')
                    ->label('Description')
                    ->placeholder('Enter category description...')
                    ->rows(3)
                    ->maxLength(500)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true)
                    ->inline(false),
            ]);
    }
}