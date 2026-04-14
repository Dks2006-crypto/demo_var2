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
                ->unique(),
            TextInput::make('password')
                ->password()
                ->minLength(6)
                ->required(),
            TextInput::make('name')
                ->label('ФИО')
                ->required()
                ->rules(['regex:/^[а-яёА-ЯЁ\s]+$/u']),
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
                ->label('Пароль'),
            $this->getPasswordConfirmationFormComponent()
                ->label('Подтверждение пароля'),
        ]);
    }
}
