<?php

namespace App\Filament\Admin\Resources\TestDriveRequests\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TestDriveRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('№')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('ФИО')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')
                    ->label('Телефон'),
                TextColumn::make('address')
                    ->label('Адрес')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('carBrand.name')
                    ->label('Марка')
                    ->sortable(),
                TextColumn::make('carModel.name')
                    ->label('Модель'),
                TextColumn::make('desired_date')
                    ->label('Дата')
                    ->date('d.m.Y')
                    ->sortable(),
                TextColumn::make('desired_time')
                    ->label('Время')
                    ->time('H:i'),
                TextColumn::make('license_series')
                    ->label('Серия ВУ')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('license_number')
                    ->label('Номер ВУ')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('license_date')
                    ->label('Дата выдачи ВУ')
                    ->date('d.m.Y')
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        'pending' => 'На рассмотрении',
                        'approved' => 'Одобрено',
                        'completed' => 'Выполнено',
                        'rejected' => 'Отклонено',
                    ]),
                SelectFilter::make('car_brand_id')
                    ->label('Марка')
                    ->relationship('carBrand', 'name'),
                Filter::make('desired_date')
                    ->schema([
                        DatePicker::make('from')->label('Дата с'),
                        DatePicker::make('to')->label('Дата по'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('desired_date', '>=', $d))
                            ->when($data['to'] ?? null, fn ($q, $d) => $q->whereDate('desired_date', '<=', $d));
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->recordActions([
                EditAction::make(),
                Action::make('approve')
                    ->label('Одобрить')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'approved']);
                        Notification::make()
                            ->title('Заявка одобрена')
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status === 'pending'),
                Action::make('completed')
                    ->label('Выполнено')
                    ->icon('heroicon-o-flag')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function ($record) {
                        $record->update(['status' => 'completed']);
                        Notification::make()
                            ->title('Заявка отмечена как выполненная')
                            ->success()
                            ->send();
                    })
                    ->visible(fn ($record) => $record->status === 'approved'),
                Action::make('reject')
                    ->label('Отклонить')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->schema([
                        Textarea::make('rejected_reason')
                            ->label('Причина отклонения')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejected_reason' => $data['rejected_reason'],
                        ]);
                        Notification::make()
                            ->title('Заявка отклонена')
                            ->danger()
                            ->send();
                    })
                    ->visible(fn ($record) => \in_array($record->status, ['pending', 'approved'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
