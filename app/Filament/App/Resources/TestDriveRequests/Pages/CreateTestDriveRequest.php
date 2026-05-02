<?php

namespace App\Filament\App\Resources\TestDriveRequests\Pages;

use App\Filament\App\Resources\TestDriveRequests\TestDriveRequestResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTestDriveRequest extends CreateRecord
{
    protected static string $resource = TestDriveRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';
        return $data;
    }

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Отправить заявку')
            ->disabled(fn (): bool => ! (bool) ($this->data['agreement'] ?? false));
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Отмена');
    }
}
