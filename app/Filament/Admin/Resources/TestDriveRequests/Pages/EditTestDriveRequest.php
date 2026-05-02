<?php

namespace App\Filament\Admin\Resources\TestDriveRequests\Pages;

use App\Filament\Admin\Resources\TestDriveRequests\TestDriveRequestResource;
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
