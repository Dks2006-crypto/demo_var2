<?php

namespace App\Filament\App\Resources\TestDriveRequests\Pages;

use App\Filament\App\Resources\TestDriveRequests\TestDriveRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestDriveRequest extends EditRecord
{
    protected static string $resource = TestDriveRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
