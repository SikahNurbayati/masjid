<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Logo: ukuran wajar & proporsi tidak terlalu lonjong (bulat/mendatar sedikit lebih masuk akal).
 */
final class CmsUploadedLogoShape implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $path = $this->resolveLocalPath($value);
        if ($path === null) {
            return;
        }

        $size = @getimagesize($path);
        if ($size === false) {
            $fail('File logo tidak terbaca sebagai gambar. Unggah JPEG, PNG, atau WebP yang valid.');

            return;
        }

        [$w, $h] = $size;

        if ($w < 32 || $h < 32) {
            $fail('Logo terlalu kecil. Unggah ulang dengan gambar sedikit lebih besar.');

            return;
        }

        if ($w > 2400 || $h > 2400) {
            $fail('Logo terlalu besar (maks. sisi 2400 px). Kecilkan di aplikasi gambar, lalu unggah ulang.');

            return;
        }

        $ratio = $w / max(1, $h);
        // Hampir persegi (sedikit mendatar/potret masih boleh); tampilan memakai object-fit sehingga ukuran bebas.
        if ($ratio < 0.76 || $ratio > 1.32) {
            $fail('Logo harus hampir persegi (lebar dan tinggi tidak boleh terlalu berbeda). Unggah ulang dengan proporsi yang lebih seimbang.');

            return;
        }
    }

    private function resolveLocalPath(mixed $value): ?string
    {
        if ($value instanceof TemporaryUploadedFile) {
            $path = $value->getRealPath();

            return ($path !== false && is_readable($path)) ? $path : null;
        }

        if ($value instanceof UploadedFile) {
            $path = $value->getRealPath();

            return ($path !== false && is_readable($path)) ? $path : null;
        }

        return null;
    }
}
