<?php

namespace App\Filament\Resources\Donations\Schemas;

use App\Filament\Forms\MoneyTextInput;
use App\Models\Donation;
use App\Support\CmsImageUploadDefaults;
use App\Support\Rupiah;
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
                    ->tel()
                    ->required(),

                TextInput::make('address')
                    ->label('Alamat lengkap'),

                ...$categoryFields,

                MoneyTextInput::configure(
                    TextInput::make('amount')
                        ->label('Jumlah (Rp)')
                        ->default(Rupiah::format(0))
                        ->required()
                        ->helperText('Gunakan 0 hanya bila belum ada nominal pasti; disarankan mengisi nominal riil. Pemisah ribuan memakai titik (contoh: 1.500.000).'),
                    allowZero: true,
                ),

                Select::make('source')
                    ->label('Sumber entri')
                    ->options(Donation::sourceOptions())
                    ->default(Donation::SOURCE_ADMIN)
                    ->required()
                    ->helperText('Pilih “Website” bila data berasal dari form publik; “Input manual admin” untuk pemasukan di luar website.'),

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
