<?php

namespace App\Support;

use App\Rules\CmsUploadedImageLayout;
use App\Rules\CmsUploadedLogoShape;
use Filament\Forms\Components\FileUpload;

/**
 * Petunjuk & batas unggah gambar konten manajemen yang konsisten + pesan validasi bahasa Indonesia.
 */
final class CmsImageUploadDefaults
{
    /**
     * 10 MB (10240 KB — satuan aturan Laravel/Filament). Server harus mengizinkan setidaknya nilai ini di PHP
     * (upload_max_filesize, post_max_size; post biasanya sedikit lebih besar) + LIVEWIRE_MAX_UPLOAD_KB.
     */
    public const IMAGE_MAX_KB_DEFAULT = 10_240;

    public const IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    public const RECEIPT_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public static function formatMaxKb(int $maxKb): string
    {
        if ($maxKb >= 1024) {
            $mb = $maxKb / 1024;

            return (fmod($mb, 1.0) === 0.0 ? (string) (int) $mb : number_format($mb, 1, ',', '')).' MB';
        }

        return $maxKb.' KB';
    }

    /**
     * @return array<string, string>
     */
    public static function standardImageValidationMessages(int $maxKb): array
    {
        $label = self::formatMaxKb($maxKb);

        return [
            'max' => "Ukuran file terlalu besar. Maksimal {$label} untuk kolom ini — kompres atau pilih file lebih kecil, lalu unggah ulang.",
            'mimetypes' => 'Format tidak diizinkan. Gunakan JPEG, PNG, WebP, atau GIF sesuai petunjuk di atas.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function receiptValidationMessages(int $maxKb): array
    {
        $label = self::formatMaxKb($maxKb);

        return [
            'max' => "Ukuran bukti terlalu besar. Maksimal {$label} — foto ulang atau kompres, lalu unggah lagi.",
            'mimetypes' => 'Bukti hanya boleh JPEG, JPG, PNG, atau WebP (bukan PDF di kolom ini).',
        ];
    }

    public static function standardImageHelperPrefix(int $maxKb): string
    {
        return 'Jenis file: JPEG, JPG, PNG, WebP, atau GIF. Maks. '.self::formatMaxKb($maxKb).'. ';
    }

    public static function receiptHelperPrefix(int $maxKb): string
    {
        return 'Jenis file: JPEG, JPG, PNG, atau WebP. Maks. '.self::formatMaxKb($maxKb).'. ';
    }

    public static function applyHero(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::heroBanner())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->previewable(false)
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: landscape (mendatar). Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyProfileHero(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::heroBanner())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: landscape (mendatar). Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyPageHeaderBackground(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::heroBanner())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: landscape (mendatar). Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyWideSideImage(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::wideSidePanel())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: landscape (mendatar). Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyGallery(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::galleryOrCard())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: potret atau landscape. Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyCardThumbnail(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return self::applyGallery($field, $maxKb);
    }

    public static function applyHolidayCover(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::holidayCover())
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Orientasi: landscape (mendatar). Kosongkan untuk gambar bawaan.'
            );
    }

    public static function applyLogo(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::IMAGE_MIMES)
            ->maxSize($maxKb)
            ->rule(new CmsUploadedLogoShape)
            ->validationMessages(self::standardImageValidationMessages($maxKb))
            ->helperText(
                self::standardImageHelperPrefix($maxKb)
                .'Bentuk: hampir persegi (bukan sangat memanjang). Kosongkan untuk logo bawaan.'
            );
    }

    public static function applyReceipt(FileUpload $field, int $maxKb = self::IMAGE_MAX_KB_DEFAULT): FileUpload
    {
        return $field
            ->image()
            ->acceptedFileTypes(self::RECEIPT_MIMES)
            ->maxSize($maxKb)
            ->rule(CmsUploadedImageLayout::receipt())
            ->validationMessages(self::receiptValidationMessages($maxKb))
            ->helperText(
                self::receiptHelperPrefix($maxKb)
                .'Orientasi: potret atau landscape.'
            );
    }

    /**
     * @return array<string, string>
     */
    public static function videoValidationMessages(int $maxKb): array
    {
        $label = self::formatMaxKb($maxKb);

        return [
            'max' => "Ukuran video terlalu besar. Maksimal {$label} — kompres atau unggah file lebih kecil.",
            'mimetypes' => 'Format video hanya MP4 atau WebM. Lihat petunjuk di atas.',
        ];
    }
}
