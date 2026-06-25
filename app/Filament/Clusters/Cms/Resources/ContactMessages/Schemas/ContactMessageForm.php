<?php

namespace App\Filament\Clusters\Cms\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('created_at')
                    ->label('Diterima pada')
                    ->disabled()
                    ->dehydrated(false)
                    ->formatStateUsing(fn ($state): string => $state
                        ? \Illuminate\Support\Carbon::parse($state)->timezone('Asia/Jakarta')->format('d M Y, H:i')
                        : '—'),

                TextInput::make('name')
                    ->label('Nama pengirim')
                    ->disabled(),

                TextInput::make('email')
                    ->label('Email')
                    ->disabled(),

                Textarea::make('message')
                    ->label('Pesan')
                    ->disabled()
                    ->rows(10)
                    ->columnSpanFull(),
            ]);
    }
}
