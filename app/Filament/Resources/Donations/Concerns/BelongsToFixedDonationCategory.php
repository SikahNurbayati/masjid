<?php

namespace App\Filament\Resources\Donations\Concerns;

use App\Filament\Concerns\ChecksKeuanganAccess;
use App\Filament\Resources\Donations\Schemas\DonationForm;
use App\Filament\Resources\Donations\Tables\DonationsTable;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToFixedDonationCategory
{
    use ChecksKeuanganAccess;

    abstract public static function getFixedCategory(): string;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('category', static::getFixedCategory());
    }

    public static function form(Schema $schema): Schema
    {
        return DonationForm::configure($schema, static::getFixedCategory());
    }

    public static function table(Table $table): Table
    {
        return DonationsTable::configure($table, static::getFixedCategory());
    }
}
