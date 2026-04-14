<?php

namespace App\Filament\Admin\Resources\TestDriveRequests\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor\TextColor;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestDriveRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('ФИО'),
                TextColumn::make('phone')
                    ->label('Телефон'),
                TextColumn::make('carBrand.name')
                    ->label('Марка'),
                TextColumn::make('carModel.name')
                    ->label('Модель'),
                TextColumn::make('desired_date')
                    ->label('Дата')
                    ->date(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Одобрить')
                    ->color('success')
                    ->action(fn ($record) => $record->update(['stauts' => 'approved']))
                    ->visible(fn ($record) => $record->status === 'pending'),
                Action::make('completed')
                    ->label('Выполнено')
                    ->color('info')
                    ->action(fn ($record) => $record->update(['status' => 'completed']))
                    ->visible(fn ($record) => $record->status === 'approved'),
                Action::make('reject')
                    ->label('Отклонён')
                    ->color('danger')
                    ->form([
                        Textarea::make('rejected_reason')
                            ->label('Причина отклонения')
                            ->required(),
                    ])
                    ->action(fn ($record, array $data) => $record->update([
                        'status' => 'rejected',
                        'rejected_reason' => $data['rejected_reason'],
                    ]))
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'approved'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
