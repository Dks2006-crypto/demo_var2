<?php

namespace App\Filament\App\Resources\TestDriveRequests\Schemas;

use App\Models\CarModel;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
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
                TextInput::make('address')
                    ->label('Адрес')
                    ->required(),
                TextInput::make('phone')
                    ->label('Номер телефона')
                    ->required()
                    ->mask('+7(999)-999-99-99')
                    ->placeholder('+7(XXX)-XXX-XX-XX'),

                DatePicker::make('desired_date')
                    ->label('Дата')
                    ->required(),
                TimePicker::make('desired_time')
                    ->label('Время')
                    ->required(),
                Section::make('Водительское удостоверение')->schema([
                    TextInput::make('license_series')
                        ->label('Серия удостоверения')
                        ->required(),
                    TextInput::make('license_number')
                        ->label('Номер удостоверения')
                        ->required(),
                    DatePicker::make('license_date')
                        ->label('Дата выдачи')
                        ->required(),
                ]),
                Select::make('car_brand_id')
                    ->label('Марка авто')
                    ->relationship('carBrand', 'name')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn(callable $set) => $set('car_model_id', null)),
                Select::make('car_model_id')
                    ->label('Желаемая модель')
                    ->required()
                    ->options(
                        fn(callable $get) =>
                        CarModel::where('brand_id', $get('car_brand_id'))
                            ->pluck('name', 'id')
                    ),
                Radio::make('payment_type')
                    ->options([
                        'cash' => 'Наличные',
                        'card' => 'Банковская карта',
                    ])
                    ->required(),
                Checkbox::make('agreement')
                    ->label('Я ознакомлен с правилами предоставления услуги тест-драйва и подтверждаю, что все указанные данные верны')
                    ->required()
                    ->accepted()
                    ->live(),
            ]);
    }
}
