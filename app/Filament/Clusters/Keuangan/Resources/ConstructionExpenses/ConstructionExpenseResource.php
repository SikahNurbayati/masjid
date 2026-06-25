<?php

namespace App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses;

use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages\CreateConstructionExpense;
use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages\EditConstructionExpense;
use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\Pages\ListConstructionExpenses;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Schemas\ExpenseForm;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Tables\ExpensesTable;
use App\Filament\Concerns\ChecksKeuanganPembangunanAccess;
use App\Filament\Concerns\HidesConstructionResourceNavForFullAdmin;
use App\Models\Expense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConstructionExpenseResource extends Resource
{
    use ChecksKeuanganPembangunanAccess;
    use HidesConstructionResourceNavForFullAdmin;

    protected static ?string $model = Expense::class;

    protected static ?string $slug = 'construction-expenses';

    protected static ?string $navigationLabel = 'Pengeluaran pembangunan';

    protected static ?string $modelLabel = 'Pengeluaran pembangunan';

    protected static ?string $pluralModelLabel = 'Pengeluaran pembangunan';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 16;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingDown;

    protected static ?string $cluster = KeuanganCluster::class;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('scope', Expense::SCOPE_CONSTRUCTION);
    }

    public static function form(Schema $schema): Schema
    {
        return ExpenseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExpensesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListConstructionExpenses::route('/'),
            'create' => CreateConstructionExpense::route('/create'),
            'edit' => EditConstructionExpense::route('/{record}/edit'),
        ];
    }
}
