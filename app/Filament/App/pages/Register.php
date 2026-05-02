<?php

namespace App\Filament\App\Pages;

use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('login')
                ->label('Логин')
                ->required()
                ->minLength(6)
                ->rules(['regex:/^[а-яёА-ЯЁ]+$/u'])
                ->validationMessages([
                    'regex' => 'Логин должен содержать только символы кириллицы.',
                    'min' => 'Логин должен содержать минимум 6 символов.',
                ])
                ->unique('users', 'login'),

            TextInput::make('name')
                ->label('ФИО')
                ->required()
                ->rules(['regex:/^[а-яёА-ЯЁ\s]+$/u'])
                ->validationMessages([
                    'regex' => 'ФИО может содержать только символы кириллицы и пробелы.',
                ]),

            TextInput::make('phone')
                ->label('Телефон')
                ->required()
                ->mask('+7(999)-999-99-99')
                ->placeholder('+7(XXX)-XXX-XX-XX'),

            TextInput::make('email')
                ->label('Эл. почта')
                ->required()
                ->email()
                ->unique('users', 'email'),

            $this->getPasswordFormComponent()
                ->label('Пароль')
                ->minLength(6)
                ->validationMessages([
                    'min' => 'Пароль должен содержать минимум 6 символов.',
                ]),
            $this->getPasswordConfirmationFormComponent()
                ->label('Подтверждение пароля'),
        ]);
    }
}
