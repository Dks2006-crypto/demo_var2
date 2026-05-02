<?php

namespace App\Filament\App\Resources\TestDriveRequests;

use App\Filament\App\Resources\TestDriveRequests\Pages\CreateTestDriveRequest;
use App\Filament\App\Resources\TestDriveRequests\Pages\ListTestDriveRequests;
use App\Filament\App\Resources\TestDriveRequests\Schemas\TestDriveRequestForm;
use App\Filament\App\Resources\TestDriveRequests\Tables\TestDriveRequestsTable;
use App\Models\Request;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TestDriveRequestResource extends Resource
{
    protected static ?string $model = Request::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Request';

    protected static ?string $modelLabel = 'Заявка на тест-драйв';

    protected static ?string $pluralModelLabel = 'Мои заявки';

    protected static ?string $navigationLabel = 'Мои заявки';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', Auth::id());
    }

    public static function form(Schema $schema): Schema
    {
        return TestDriveRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestDriveRequestsTable::configure($table);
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
            'index' => ListTestDriveRequests::route('/'),
            'create' => CreateTestDriveRequest::route('/create'),
        ];
    }
}
