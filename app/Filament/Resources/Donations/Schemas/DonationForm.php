<?php

namespace App\Filament\Resources\Donations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('address'),
                TextInput::make('category')
                    ->required(),
                TextInput::make('payment_method')
                    ->required(),
                TextInput::make('receipt_path'),
            ]);
    }
}
