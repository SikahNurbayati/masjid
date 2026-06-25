<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\Expense;
use Illuminate\Database\Eloquent\Builder;

final class FinanceScope
{
    public const ALL = 'all';

    public const MASJID = 'masjid';

    public const CONSTRUCTION = 'construction';

    public function __construct(private readonly string $scope) {}

    public static function all(): self
    {
        return new self(self::ALL);
    }

    public static function masjid(): self
    {
        return new self(self::MASJID);
    }

    public static function construction(): self
    {
        return new self(self::CONSTRUCTION);
    }

    public function key(): string
    {
        return $this->scope;
    }

    public function isAll(): bool
    {
        return $this->scope === self::ALL;
    }

    public function isConstruction(): bool
    {
        return $this->scope === self::CONSTRUCTION;
    }

    /**
     * @return Builder<Donation>
     */
    public function donationsQuery(): Builder
    {
        $query = Donation::query();

        if ($this->isAll()) {
            return $query;
        }

        if ($this->isConstruction()) {
            return $query->where('category', Donation::CATEGORY_CONSTRUCTION);
        }

        return $query->where('category', '!=', Donation::CATEGORY_CONSTRUCTION);
    }

    /**
     * @return Builder<Expense>
     */
    public function expensesQuery(): Builder
    {
        if ($this->isAll()) {
            return Expense::query();
        }

        $scope = $this->isConstruction()
            ? Expense::SCOPE_CONSTRUCTION
            : Expense::SCOPE_MASJID;

        return Expense::query()->where('scope', $scope);
    }

    public function exportTitle(): string
    {
        return match ($this->scope) {
            self::CONSTRUCTION => 'REKAP KEUANGAN PEMBANGUNAN',
            self::ALL => 'REKAP KEUANGAN MASJID (LENGKAP)',
            default => 'REKAP KEUANGAN MASJID',
        };
    }

    public function exportFilenamePrefix(): string
    {
        return $this->isConstruction()
            ? 'rekap-pembangunan'
            : 'rekap-keuangan';
    }
}
