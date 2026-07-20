<?php

namespace App\Filament\Resources\WorkTasks;

use App\Filament\Resources\WorkTasks\Pages\CreateWorkTask;
use App\Filament\Resources\WorkTasks\Pages\EditWorkTask;
use App\Filament\Resources\WorkTasks\Pages\ListWorkTasks;
use App\Filament\Resources\WorkTasks\Schemas\WorkTaskForm;
use App\Filament\Resources\WorkTasks\Tables\WorkTasksTable;
use App\Models\WorkTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WorkTaskResource extends Resource
{
    protected static ?string $model = WorkTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return WorkTaskForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WorkTasksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorkTasks::route('/'),
            'create' => CreateWorkTask::route('/create'),
            'edit' => EditWorkTask::route('/{record}/edit'),
        ];
    }
}
