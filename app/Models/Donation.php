<?php

namespace App\Models;

use App\Support\PublicPageCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    public const CATEGORY_INFAQ = 'infaq';

    public const CATEGORY_ORPHANS = 'orphans';

    public const CATEGORY_CONSTRUCTION = 'construction';

    public const SOURCE_WEBSITE = 'website';

    public const SOURCE_ADMIN = 'admin';

    protected $fillable = [
        'full_name',
        'phone',
        'address',
        'category',
        'amount',
        'source',
        'payment_method',
        'receipt_path',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => PublicPageCache::forgetDonationStats());
        static::deleted(fn () => PublicPageCache::forgetDonationStats());
    }

    /**
     * @return array<int, string>
     */
    public static function categories(): array
    {
        return [
            self::CATEGORY_INFAQ,
            self::CATEGORY_ORPHANS,
            self::CATEGORY_CONSTRUCTION,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            self::CATEGORY_INFAQ => 'Infaq',
            self::CATEGORY_ORPHANS => 'Santunan yatim',
            self::CATEGORY_CONSTRUCTION => 'Pembangunan',
        ];
    }

    public static function sourceOptions(): array
    {
        return [
            self::SOURCE_WEBSITE => 'Website (jamaah)',
            self::SOURCE_ADMIN => 'Input manual admin',
        ];
    }

    /**
     * Metode pembayaran: nilai dari form publik (bsi, bca, qris) atau input admin (transfer, qris, tunai).
     *
     * @return array<string, string>
     */
    public static function paymentMethodOptions(): array
    {
        return [
            'bsi' => 'BSI',
            'bca' => 'BCA',
            'qris' => 'QRIS',
            'transfer' => 'Transfer bank',
            'cash' => 'Tunai',
        ];
    }
}
