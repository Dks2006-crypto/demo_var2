<?php

namespace App\Filament\Admin\Resources\TestDriveRequests\Schemas;

use App\Models\CarModel;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestDriveRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Клиент')->schema([
                    Select::make('user_id')
                        ->label('Пользователь')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->required()
                        ->disabled(),
                    TextInput::make('phone')
                        ->label('Телефон')
                        ->mask('+7(999)-999-99-99')
                        ->required(),
                    TextInput::make('address')
                        ->label('Адрес')
                        ->required(),
                ])->columns(3),

                Section::make('Тест-драйв')->schema([
                    DatePicker::make('desired_date')
                        ->label('Дата')
                        ->required(),
                    TimePicker::make('desired_time')
                        ->label('Время')
                        ->required(),
                    Select::make('car_brand_id')
                        ->label('Марка')
                        ->relationship('carBrand', 'name')
                        ->reactive()
                        ->required()
                        ->afterStateUpdated(fn (callable $set) => $set('car_model_id', null)),
                    Select::make('car_model_id')
                        ->label('Модель')
                        ->options(
                            fn (callable $get) => CarModel::where('brand_id', $get('car_brand_id'))->pluck('name', 'id')
                        )
                        ->required(),
                    Radio::make('payment_type')
                        ->label('Тип оплаты')
                        ->options([
                            'cash' => 'Наличные',
                            'card' => 'Банковская карта',
                        ])
                        ->required(),
                ])->columns(2),

                Section::make('Водительское удостоверение')->schema([
                    TextInput::make('license_series')
                        ->label('Серия')
                        ->required(),
                    TextInput::make('license_number')
                        ->label('Номер')
                        ->required(),
                    DatePicker::make('license_date')
                        ->label('Дата выдачи')
                        ->required(),
                ])->columns(3),

                Section::make('Статус')->schema([
                    Radio::make('status')
                        ->label('Статус')
                        ->options([
                            'pending' => 'На рассмотрении',
                            'approved' => 'Одобрено',
                            'completed' => 'Выполнено',
                            'rejected' => 'Отклонено',
                        ])
                        ->required()
                        ->reactive(),
                    Textarea::make('rejected_reason')
                        ->label('Причина отклонения')
                        ->visible(fn (callable $get) => $get('status') === 'rejected')
                        ->required(fn (callable $get) => $get('status') === 'rejected'),
                ]),
            ]);
    }
}
