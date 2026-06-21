<?php

namespace App\Support;

use App\Models\Donation;
use App\Models\DonationPageContent;
use App\Models\HomeConstructionHighlight;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class DonationTotals
{
    /**
     * Ringkasan agregat donasi untuk beranda (di-cache agar tidak query berulang).
     *
     * @return array{construction: int, all: int, donors: int}
     */
    public static function cachedSummaryForHome(): array
    {
        /** @var array{construction: int, all: int, donors: int} $summary */
        $summary = Cache::remember(
            PublicPageCache::donationStatsKey(),
            PublicPageCache::DONATION_STATS_SECONDS,
            function (): array {
                $construction = (int) round((float) Donation::query()
                    ->where('category', Donation::CATEGORY_CONSTRUCTION)
                    ->sum('amount'));

                return [
                    'construction' => $construction,
                    'all' => (int) round((float) Donation::query()->sum('amount')),
                    'donors' => (int) (DB::table('donations')
                        ->whereNotNull('phone')
                        ->where('phone', '!=', '')
                        ->selectRaw('COUNT(DISTINCT phone) as c')
                        ->value('c') ?? 0),
                ];
            }
        );

        return $summary;
    }

    public static function constructionAmountInt(): int
    {
        return self::cachedSummaryForHome()['construction'];
    }

    /**
     * Total donasi pembangunan dalam rentang waktu (inklusif).
     */
    public static function constructionAmountBetween(Carbon $start, Carbon $end): int
    {
        return (int) round((float) Donation::query()
            ->where('category', Donation::CATEGORY_CONSTRUCTION)
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount'));
    }

    /**
     * Minggu berjalan (Senin 00:00 – sekarang), dipakai laporan Jumat.
     */
    public static function constructionAmountThisWeekInt(): int
    {
        return self::constructionAmountBetween(
            now()->startOfWeek(Carbon::MONDAY)->startOfDay(),
            now(),
        );
    }

    public static function allAmountInt(): int
    {
        return self::cachedSummaryForHome()['all'];
    }

    public static function donorCountDistinct(): int
    {
        return self::cachedSummaryForHome()['donors'];
    }

    /**
     * Progress 0–100 terhadap target (konstruksi), nilai mentah — jangan dibulatkan ke 1 desimal
     * agar target besar (miliar) vs donasi awal (juta) tetap terbaca (mis. 0,03%).
     */
    public static function constructionProgressPercent(int $goalAmount): float
    {
        if ($goalAmount < 1) {
            return 0.0;
        }

        $total = self::constructionAmountInt();
        if ($total < 1) {
            return 0.0;
        }

        return min(100.0, ($total / $goalAmount) * 100);
    }

    /** @deprecated Gunakan constructionProgressPercent */
    public static function constructionPercent(int $goalAmount): float
    {
        return self::constructionProgressPercent($goalAmount);
    }

    /**
     * Format persen untuk tampilan Indonesia: lebih banyak desimal bila &lt; 1%.
     */
    public static function formatProgressPercent(float $value): string
    {
        if ($value <= 0) {
            return '0';
        }

        if ($value < 0.01) {
            return rtrim(rtrim(number_format($value, 4, ',', '.'), '0'), ',') ?: '0';
        }

        if ($value < 1) {
            return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',') ?: '0';
        }

        if ($value < 10) {
            return rtrim(rtrim(number_format($value, 1, ',', '.'), '0'), ',') ?: '0';
        }

        return (string) (int) round(min(100.0, $value));
    }

    /**
     * Format persen tampilan ID (delegasi ke formatProgressPercent).
     */
    public static function formatPercentId(float $value): string
    {
        return self::formatProgressPercent($value);
    }

    /**
     * Lebar bar progres (%) — tetap jujur; untuk nilai sangat kecil beri lantai minimal supaya terlihat.
     */
    public static function progressBarWidthPercent(float $rawPercent, int $collectedTotal): float
    {
        if ($collectedTotal < 1 || $rawPercent <= 0) {
            return 0.0;
        }

        $p = min(100.0, $rawPercent);

        if ($p < 0.1) {
            return max($p, 0.1);
        }

        return $p;
    }

    public static function formattedRupiahFromInt(int $amount): string
    {
        return 'Rp '.Rupiah::format($amount);
    }

    /**
     * @return array{infaq: array{total: string, donors: int, percent: float}, construction: array{total: string, donors: int, percent: float}, orphans: array{total: string, donors: int, percent: float}}
     */
    public static function progressByCategory(): array
    {
        /** @var array{infaq: array{total: string, donors: int, percent: float}, construction: array{total: string, donors: int, percent: float}, orphans: array{total: string, donors: int, percent: float}} $cached */
        $cached = Cache::remember(
            PublicPageCache::donationProgressKey(),
            PublicPageCache::DONATION_STATS_SECONDS,
            fn (): array => self::buildProgressByCategory()
        );

        return $cached;
    }

    /**
     * @return array{infaq: array{total: string, donors: int, percent: float}, construction: array{total: string, donors: int, percent: float}, orphans: array{total: string, donors: int, percent: float}}
     */
    protected static function buildProgressByCategory(): array
    {
        $goals = DonationPageContent::instance()->categoryGoalAmounts();
        $constructionGoal = max(1, (int) ($goals[Donation::CATEGORY_CONSTRUCTION] ?? HomeConstructionHighlight::instance()->goal_amount ?: 500_000_000));

        $goals = [
            Donation::CATEGORY_INFAQ => max(1, (int) ($goals[Donation::CATEGORY_INFAQ] ?? 200_000_000)),
            Donation::CATEGORY_CONSTRUCTION => $constructionGoal,
            Donation::CATEGORY_ORPHANS => max(1, (int) ($goals[Donation::CATEGORY_ORPHANS] ?? 150_000_000)),
        ];

        $rows = Donation::query()
            ->select('category', DB::raw('SUM(amount) as total'), DB::raw('COUNT(DISTINCT phone) as donors'))
            ->groupBy('category')
            ->get()
            ->keyBy('category');

        $make = function (string $cat) use ($rows, $goals): array {
            $r = $rows->get($cat);
            $total = $r ? (int) $r->total : 0;
            $donors = $r ? (int) $r->donors : 0;
            $goal = max(1, (int) ($goals[$cat] ?? 1));
            $p = $total < 1 ? 0.0 : min(100.0, ($total / $goal) * 100);

            return [
                'total' => self::formattedRupiahFromInt($total),
                'donors' => $donors,
                'percent' => $p,
            ];
        };

        return [
            'infaq' => $make(Donation::CATEGORY_INFAQ),
            'construction' => $make(Donation::CATEGORY_CONSTRUCTION),
            'orphans' => $make(Donation::CATEGORY_ORPHANS),
        ];
    }
}
