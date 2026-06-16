<?php

namespace App\Filament\Forms;

use App\Rules\RupiahAmountRule;
use App\Support\Rupiah;
use Filament\Forms\Components\TextInput;

final class MoneyTextInput
{
    /**
     * Input nominal Rupiah: tampilan pemisah ribuan titik, nilai tersimpan angka murni.
     */
    public static function configure(TextInput $field, bool $allowZero = true): TextInput
    {
        return $field
            ->prefix('Rp')
            ->extraInputAttributes(['inputmode' => 'decimal', 'autocomplete' => 'off'])
            ->formatStateUsing(function ($state): string {
                if ($state === null || $state === '') {
                    return '';
                }

                return Rupiah::format($state);
            })
            ->dehydrateStateUsing(fn ($state): float => Rupiah::toDecimal((string) $state))
            ->rules([new RupiahAmountRule($allowZero)]);
    }
}
