<?php

namespace App\Filament\App\Resources\TestDriveRequests\Pages;

use App\Filament\App\Resources\TestDriveRequests\TestDriveRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestDriveRequest extends CreateRecord
{
    protected static string $resource = TestDriveRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';
        return $data;
    }
}
