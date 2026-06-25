<?php

namespace App\Filament\Forms;

use App\Rules\RupiahAmountRule;
use App\Support\Rupiah;
use Filament\Forms\Components\TextInput;
use Filament\Support\RawJs;

final class MoneyTextInput
{
    /**
     * Input nominal Rupiah: tampilan pemisah ribuan titik, nilai tersimpan angka murni.
     */
    public static function configure(TextInput $field, bool $allowZero = true, ?string $placeholder = '0'): TextInput
    {
        $field = $field->placeholder($placeholder);

        return $field
            ->prefix('Rp')
            ->extraInputAttributes(['inputmode' => 'numeric', 'autocomplete' => 'off'])
            ->mask(RawJs::make(<<<'JS'
                $input.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')
            JS))
            ->live(onBlur: false)
            ->formatStateUsing(function ($state): string {
                if (self::isEmptyMoneyState($state)) {
                    return '';
                }

                return Rupiah::format($state);
            })
            ->dehydrateStateUsing(fn ($state): float => Rupiah::toDecimal((string) $state))
            ->rules([new RupiahAmountRule($allowZero)]);
    }

    private static function isEmptyMoneyState(mixed $state): bool
    {
        if ($state === null || $state === '') {
            return true;
        }

        return Rupiah::parse((string) $state) === 0;
    }
}
