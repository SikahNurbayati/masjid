<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationPageContent extends Model
{
    protected $table = 'donation_page_contents';

    protected $fillable = [
        'page_title',
        'intro_kicker',
        'intro_title',
        'intro_lead',
        'intro_mini_payment_label',
        'intro_mini_payment_value',
        'intro_mini_confirm_label',
        'intro_mini_confirm_value',
        'form_kicker',
        'form_title',
        'payment_section_kicker',
        'payment_section_title',
        'categories',
        'payment_methods',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'categories' => 'array',
            'payment_methods' => 'array',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create(self::defaultAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        $constructionGoal = (int) (HomeConstructionHighlight::instance()->goal_amount ?: 500_000_000);

        return [
            'page_title' => 'Donasi',
            'intro_kicker' => 'About Our Donation',
            'intro_title' => 'Mari Berbagi untuk Kemaslahatan',
            'intro_lead' => 'Donasi Anda membantu operasional masjid, pembangunan fasilitas, dan program sosial. Kami berkomitmen untuk pencatatan yang rapi dan transparan.',
            'intro_mini_payment_label' => 'Pembayaran',
            'intro_mini_payment_value' => 'Transfer bank / QRIS',
            'intro_mini_confirm_label' => 'Konfirmasi',
            'intro_mini_confirm_value' => 'Upload bukti transfer',
            'form_kicker' => 'Donation Form',
            'form_title' => 'Form Donasi',
            'payment_section_kicker' => 'Payment',
            'payment_section_title' => 'Metode Pembayaran',
            'categories' => [
                [
                    'key' => Donation::CATEGORY_INFAQ,
                    'title' => 'Infaq',
                    'goal_amount' => 200_000_000,
                ],
                [
                    'key' => Donation::CATEGORY_CONSTRUCTION,
                    'title' => 'Pembangunan',
                    'goal_amount' => max(1, $constructionGoal),
                ],
                [
                    'key' => Donation::CATEGORY_ORPHANS,
                    'title' => 'Sedekah Yatim',
                    'goal_amount' => 150_000_000,
                ],
            ],
            'payment_methods' => [
                ['key' => 'bsi', 'label' => 'BSI - 123456789', 'account' => 'a.n. DKM Masjid'],
                ['key' => 'bca', 'label' => 'BCA - 987654321', 'account' => 'a.n. DKM Masjid'],
                ['key' => 'qris', 'label' => 'QRIS', 'account' => 'Scan QR di papan informasi'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicViewArray(): array
    {
        $d = self::defaultAttributes();
        $categories = $this->resolvedCategories();
        $paymentMethods = $this->resolvedPaymentMethods();

        $titleMap = [];
        foreach ($categories as $cat) {
            $key = (string) ($cat['key'] ?? '');
            if ($key !== '') {
                $titleMap[$key] = (string) ($cat['title'] ?? $key);
            }
        }

        return [
            'pageTitle' => $this->page_title ?: $d['page_title'],
            'introKicker' => $this->intro_kicker ?: $d['intro_kicker'],
            'introTitle' => $this->intro_title ?: $d['intro_title'],
            'introLead' => $this->intro_lead ?: $d['intro_lead'],
            'introMiniPaymentLabel' => $this->intro_mini_payment_label ?: $d['intro_mini_payment_label'],
            'introMiniPaymentValue' => $this->intro_mini_payment_value ?: $d['intro_mini_payment_value'],
            'introMiniConfirmLabel' => $this->intro_mini_confirm_label ?: $d['intro_mini_confirm_label'],
            'introMiniConfirmValue' => $this->intro_mini_confirm_value ?: $d['intro_mini_confirm_value'],
            'formKicker' => $this->form_kicker ?: $d['form_kicker'],
            'formTitle' => $this->form_title ?: $d['form_title'],
            'paymentSectionKicker' => $this->payment_section_kicker ?: $d['payment_section_kicker'],
            'paymentSectionTitle' => $this->payment_section_title ?: $d['payment_section_title'],
            'categories' => $categories,
            'paymentMethods' => $paymentMethods,
            'categoryTitleMap' => $titleMap,
        ];
    }

    /**
     * @return array<string, int>
     */
    public function categoryGoalAmounts(): array
    {
        $goals = [];
        foreach ($this->resolvedCategories() as $cat) {
            $key = (string) ($cat['key'] ?? '');
            if ($key === '') {
                continue;
            }
            $goals[$key] = max(1, (int) ($cat['goal_amount'] ?? 1));
        }

        $defaults = self::defaultAttributes()['categories'];
        foreach ($defaults as $row) {
            $key = (string) ($row['key'] ?? '');
            if ($key !== '' && ! isset($goals[$key])) {
                $goals[$key] = max(1, (int) ($row['goal_amount'] ?? 1));
            }
        }

        return $goals;
    }

    /**
     * @return list<array{key: string, title: string, goal_amount: int}>
     */
    public function resolvedCategories(): array
    {
        $rows = is_array($this->categories) ? $this->categories : [];
        if ($rows === []) {
            $rows = self::defaultAttributes()['categories'];
        }

        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $key = (string) ($row['key'] ?? '');
            if ($key === '') {
                continue;
            }
            $out[] = [
                'key' => $key,
                'title' => (string) ($row['title'] ?? ''),
                'goal_amount' => max(1, (int) ($row['goal_amount'] ?? 1)),
            ];
        }

        return $out !== [] ? $out : self::defaultAttributes()['categories'];
    }

    /**
     * @return list<array{key: string, label: string, account: string}>
     */
    public function resolvedPaymentMethods(): array
    {
        $rows = is_array($this->payment_methods) ? $this->payment_methods : [];
        if ($rows === []) {
            $rows = self::defaultAttributes()['payment_methods'];
        }

        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $key = (string) ($row['key'] ?? '');
            $label = (string) ($row['label'] ?? '');
            if ($key === '' || $label === '') {
                continue;
            }
            $out[] = [
                'key' => $key,
                'label' => $label,
                'account' => (string) ($row['account'] ?? ''),
            ];
        }

        return $out !== [] ? $out : self::defaultAttributes()['payment_methods'];
    }
}
