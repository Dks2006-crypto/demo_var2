<?php

namespace App\Filament\Admin\Resources\TestDriveRequests;

use App\Filament\Admin\Resources\TestDriveRequests\Pages\EditTestDriveRequest;
use App\Filament\Admin\Resources\TestDriveRequests\Pages\ListTestDriveRequests;
use App\Filament\Admin\Resources\TestDriveRequests\Schemas\TestDriveRequestForm;
use App\Filament\Admin\Resources\TestDriveRequests\Tables\TestDriveRequestsTable;
use App\Models\Request;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TestDriveRequestResource extends Resource
{
    protected static ?string $model = Request::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Request';

    protected static ?string $modelLabel = 'Заявка на тест-драйв';

    protected static ?string $pluralModelLabel = 'Заявки на тест-драйв';

    protected static ?string $navigationLabel = 'Заявки';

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
            'edit' => EditTestDriveRequest::route('/{record}/edit'),
        ];
    }
}
