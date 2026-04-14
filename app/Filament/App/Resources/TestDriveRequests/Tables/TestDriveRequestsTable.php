<?php

namespace App\Filament\App\Resources\TestDriveRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestDriveRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('carBrand.name')
                    ->label('Марка'),
                TextColumn::make('carModel.name')
                    ->label('Модель'),
                TextColumn::make('desired_date')
                    ->label('Дата')
                    ->date(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn (string $state) =>
                        match($state) {
                            'pending' => 'warning',
                            'approved' => 'success',
                            'completed' => 'info',
                            'rejected' => 'danger',
                        }
                    ),
                TextColumn::make('rejected_reason')
                    ->label('Причина отключения'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
