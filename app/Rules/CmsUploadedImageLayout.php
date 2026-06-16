<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Validasi dimensi & orientasi gambar yang baru diunggah (bukan path string yang sudah tersimpan).
 */
final class CmsUploadedImageLayout implements ValidationRule
{
    public function __construct(
        private readonly ?int $minWidth,
        private readonly ?int $minHeight,
        private readonly bool $requireLandscape,
        private readonly bool $requireSquare = false,
        private readonly ?string $sizeFailMessage = null,
        private readonly ?string $orientationFailMessage = null,
        private readonly ?string $squareFailMessage = null,
        /** Lebar/tinggi boleh berapa pun asalkan rasio dalam rentang ini (hampir persegi). */
        private readonly float $squareRatioMin = 0.82,
        private readonly float $squareRatioMax = 1.22,
    ) {}

    public static function heroBanner(): self
    {
        return new self(
            minWidth: null,
            minHeight: null,
            requireLandscape: true,
            requireSquare: false,
            sizeFailMessage: null,
            orientationFailMessage: 'Untuk latar ini wajib foto mendatar (landscape): lebar harus lebih besar dari tinggi. Unggah ulang dengan foto yang diputar/diambil dalam mode mendatar.',
        );
    }

    public static function wideSidePanel(): self
    {
        return new self(
            minWidth: null,
            minHeight: null,
            requireLandscape: true,
            requireSquare: false,
            sizeFailMessage: null,
            orientationFailMessage: 'Untuk panel ini gunakan foto mendatar (landscape): lebar harus lebih besar dari tinggi. Silakan unggah ulang.',
        );
    }

    public static function galleryOrCard(): self
    {
        return new self(
            minWidth: null,
            minHeight: null,
            requireLandscape: false,
            requireSquare: false,
            sizeFailMessage: null,
            orientationFailMessage: null,
        );
    }

    public static function holidayCover(): self
    {
        return new self(
            minWidth: null,
            minHeight: null,
            requireLandscape: true,
            requireSquare: false,
            sizeFailMessage: null,
            orientationFailMessage: 'Sampul acara sebaiknya mendatar (landscape). Lebar harus lebih besar dari tinggi. Unggah ulang dengan orientasi yang sesuai.',
        );
    }

    public static function receipt(): self
    {
        return new self(
            minWidth: 120,
            minHeight: 120,
            requireLandscape: false,
            requireSquare: false,
            sizeFailMessage: 'Gambar bukti terlalu kecil agar teks terbaca. Unggah foto yang lebih besar atau lebih dekat, lalu coba lagi.',
            orientationFailMessage: null,
        );
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $path = $this->resolveLocalPath($value);
        if ($path === null) {
            return;
        }

        $size = @getimagesize($path);
        if ($size === false) {
            $fail('File tidak terbaca sebagai gambar. Coba format JPEG, PNG, atau WebP yang lain, lalu unggah ulang.');

            return;
        }

        [$w, $h] = $size;

        if ($this->minWidth !== null && $this->minHeight !== null) {
            if ($w < $this->minWidth || $h < $this->minHeight) {
                $fail($this->sizeFailMessage ?? "Gambar minimal {$this->minWidth}×{$this->minHeight} px. Unggah ulang dengan ukuran yang sesuai.");

                return;
            }
        }

        if ($this->requireLandscape && $w <= $h) {
            $fail($this->orientationFailMessage ?? 'Gunakan foto mendatar (landscape): lebar harus lebih besar dari tinggi. Unggah ulang.');

            return;
        }

        if ($this->requireSquare) {
            $ratio = $w / max(1, $h);
            if ($ratio < $this->squareRatioMin || $ratio > $this->squareRatioMax) {
                $fail($this->squareFailMessage ?? 'Untuk kolom ini gunakan gambar hampir persegi (lebar dan tinggi mendekati sama). Unggah ulang dengan proporsi yang sesuai.');

                return;
            }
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
