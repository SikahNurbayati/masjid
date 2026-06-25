<?php

namespace App\Filament\Clusters\Keuangan\Resources\Expenses;

use App\Filament\Concerns\ChecksKeuanganUmumAccess;
use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Pages\CreateExpense;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Pages\EditExpense;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Pages\ListExpenses;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Schemas\ExpenseForm;
use App\Filament\Clusters\Keuangan\Resources\Expenses\Tables\ExpensesTable;
use App\Models\Expense;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExpenseResource extends Resource
{
    use ChecksKeuanganUmumAccess;
    protected static ?string $model = Expense::class;

    protected static ?string $navigationLabel = 'Pengeluaran';

    protected static ?string $modelLabel = 'Pengeluaran';

    protected static ?string $pluralModelLabel = 'Pengeluaran';

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 15;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingDown;

    protected static ?string $cluster = KeuanganCluster::class;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('scope', Expense::SCOPE_MASJID);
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExpenses::route('/'),
            'create' => CreateExpense::route('/create'),
            'edit' => EditExpense::route('/{record}/edit'),
        ];
    }
}
