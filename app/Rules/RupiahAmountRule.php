<?php

namespace App\Rules;

use App\Support\Rupiah;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validasi nominal uang (format ribuan titik) untuk Filament / Laravel.
 * Dipisah dari closure di ->rules() agar tidak di-resolve salah oleh Filament (DI $attribute).
 */
final class RupiahAmountRule implements ValidationRule
{
    public function __construct(
        private readonly bool $allowZero = true,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $n = Rupiah::parse((string) $value);
        if ($n < 0) {
            $fail('Nominal tidak boleh negatif.');
        }
        if (! $this->allowZero && $n < 1) {
            $fail('Nominal minimal Rp 1.');
        }
    }
}
