<?php

namespace App\Filament\Clusters\KelolaAkun\Resources\PanelUsers;

use App\Filament\Clusters\KelolaAkun\KelolaAkunCluster;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages\CreatePanelUser;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages\EditPanelUser;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Pages\ListPanelUsers;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Schemas\PanelUserForm;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\Tables\PanelUsersTable;
use App\Filament\Concerns\ChecksKelolaAkunAccess;
use App\Models\User;
use App\Support\UserRole;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PanelUserResource extends Resource
{
    use ChecksKelolaAkunAccess;

    protected static ?string $model = User::class;

    protected static ?string $slug = 'kelola-akun';

    protected static ?string $navigationLabel = 'Akun panel';

    protected static ?string $modelLabel = 'Akun panel';

    protected static ?string $pluralModelLabel = 'Akun panel';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $cluster = KelolaAkunCluster::class;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('role', UserRole::panelRoles());
    }

    public static function form(Schema $schema): Schema
    {
        return PanelUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PanelUsersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPanelUsers::route('/'),
            'create' => CreatePanelUser::route('/create'),
            'edit' => EditPanelUser::route('/{record}/edit'),
        ];
    }
}
