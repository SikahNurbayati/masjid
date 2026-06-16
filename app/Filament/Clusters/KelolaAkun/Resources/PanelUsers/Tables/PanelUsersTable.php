<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Tables;

use App\Models\User;
use App\Support\PanelUserAccess;
use App\Support\UserRole;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PanelUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->formatStateUsing(fn (string $state): string => UserRole::labels()[$state] ?? $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make()
                    ->visible(fn (User $record): bool => PanelUserAccess::canManageUser(auth()->user(), $record)),
                DeleteAction::make()
                    ->visible(fn (User $record): bool => PanelUserAccess::canDeleteUser(auth()->user(), $record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => UserRole::isFullAdmin(auth()->user())),
                ]),
            ]);
    }
}
