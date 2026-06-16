<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Schemas;

use App\Support\PanelUserAccess;
use App\Support\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PanelUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email login')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->label('Kata sandi')
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Saat edit, kosongkan jika tidak ingin mengubah kata sandi.'),

                Select::make('role')
                    ->label('Peran panel')
                    ->options(fn (): array => PanelUserAccess::assignableRoles(auth()->user()))
                    ->default(UserRole::CMS)
                    ->required()
                    ->helperText('Hanya administrator penuh yang dapat mengelola akun panel.'),
            ]);
    }
}
