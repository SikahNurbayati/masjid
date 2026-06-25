<?php

namespace App\Filament\Resources\Donations\Tables;

use App\Models\Donation;
use App\Support\CmsStorage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class DonationsTable
{
    public static function configure(Table $table, ?string $fixedCategory = null): Table
    {
        $columns = [
            TextColumn::make('full_name')
                ->label('Nama')
                ->searchable(),
        ];

        if ($fixedCategory === null) {
            $columns[] = TextColumn::make('category')
                ->label('Kategori')
                ->formatStateUsing(fn (string $state): string => Donation::categoryOptions()[$state] ?? $state)
                ->badge()
                ->searchable();
        }

        $columns[] = TextColumn::make('amount')
            ->label('Jumlah')
            ->formatStateUsing(fn ($state): string => Number::currency((float) $state, 'IDR', 'id'))
            ->sortable();

        $columns[] = TextColumn::make('source')
            ->label('Sumber')
            ->formatStateUsing(fn (string $state): string => Donation::sourceOptions()[$state] ?? $state)
            ->badge()
            ->color(fn (string $state): string => $state === Donation::SOURCE_WEBSITE ? 'info' : 'gray')
            ->toggleable();

        $columns[] = TextColumn::make('payment_method')
            ->label('Metode')
            ->formatStateUsing(fn (?string $state): string => $state === null || $state === ''
                ? '—'
                : (Donation::paymentMethodOptions()[$state] ?? $state))
            ->toggleable();

        $columns[] = TextColumn::make('receipt_path')
            ->label('Bukti pembayaran')
            ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Lihat' : '—')
            ->url(fn (Donation $record): ?string => filled($record->receipt_path)
                ? CmsStorage::publicUrl($record->receipt_path)
                : null)
            ->openUrlInNewTab()
            ->color(fn (Donation $record): string => filled($record->receipt_path) ? 'primary' : 'gray');

        $columns[] = TextColumn::make('phone')
            ->label('Telepon')
            ->searchable()
            ->toggleable(isToggledHiddenByDefault: true);

        $columns[] = TextColumn::make('created_at')
            ->label('Tanggal')
            ->dateTime()
            ->sortable();

        $filters = [
            SelectFilter::make('source')
                ->label('Sumber')
                ->options(Donation::sourceOptions()),
            SelectFilter::make('payment_method')
                ->label('Metode')
                ->options(Donation::paymentMethodOptions()),
        ];

        if ($fixedCategory === null) {
            array_unshift($filters, SelectFilter::make('category')
                ->label('Kategori')
                ->options(Donation::categoryOptions()));
        }

        return $table
            ->columns($columns)
            ->defaultSort('created_at', 'desc')
            ->filters($filters)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
