<?php

namespace App\Filament\Resources\WorkTasks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('work_category_id')
                    ->relationship('workCategory', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('unit')
                    ->default('pcs'),
                Toggle::make('is_active'),
            ]);
    }
}
