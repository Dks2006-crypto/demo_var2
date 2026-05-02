<?php

namespace App\Filament\App\Resources\TestDriveRequests\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestDriveRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('№')
                    ->sortable(),
                TextColumn::make('carBrand.name')
                    ->label('Марка'),
                TextColumn::make('carModel.name')
                    ->label('Модель'),
                TextColumn::make('desired_date')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('desired_time')
                    ->label('Время')
                    ->time('H:i'),
                TextColumn::make('payment_type')
                    ->label('Оплата')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cash' => 'Наличные',
                        'card' => 'Банковская карта',
                        default => $state,
                    }),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'На рассмотрении',
                        'approved' => 'Одобрено',
                        'completed' => 'Выполнено',
                        'rejected' => 'Отклонено',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'completed' => 'info',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('rejected_reason')
                    ->label('Причина отклонения')
                    ->wrap(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->recordActions([])
            ->toolbarActions([]);
    }
}
