<?php

namespace App\Filament\Resources\Donations\Schemas;

use App\Filament\Forms\MoneyTextInput;
use App\Models\Donation;
use App\Support\CmsImageUploadDefaults;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema, ?string $fixedCategory = null): Schema
    {
        $categoryFields = $fixedCategory === null
            ? [
                Select::make('category')
                    ->label('Kategori pemasukan')
                    ->options(Donation::categoryOptions())
                    ->required(),
            ]
            : [
                Hidden::make('category')
                    ->default($fixedCategory)
                    ->required(),
            ];

        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nama lengkap')
                    ->required(),

                TextInput::make('phone')
                    ->label('Nomor telepon')
                    ->tel(),

                TextInput::make('address')
                    ->label('Alamat lengkap'),

                ...$categoryFields,

                MoneyTextInput::configure(
                    TextInput::make('amount')
                        ->label('Jumlah (Rp)')
                        ->required(),
                    allowZero: true,
                ),

                Hidden::make('source')
                    ->default(Donation::SOURCE_ADMIN),

                Select::make('payment_method')
                    ->label('Metode pembayaran')
                    ->options(Donation::paymentMethodOptions())
                    ->required(),

                CmsImageUploadDefaults::applyReceipt(
                    FileUpload::make('receipt_path')
                        ->label('Bukti pembayaran')
                        ->disk('public')
                        ->directory('receipts'),
                ),
            ]);
    }
}
