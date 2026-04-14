<?php

namespace App\Filament\App\Resources\TestDriveRequests\Pages;

use App\Filament\App\Resources\TestDriveRequests\TestDriveRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestDriveRequests extends ListRecords
{
    protected static string $resource = TestDriveRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
