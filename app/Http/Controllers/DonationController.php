<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationPageContent;
use App\Support\CmsImageUploadDefaults;
use App\Support\DonationTotals;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(): View
    {
        $content = DonationPageContent::instance();

        return view('donation', array_merge(
            $content->toPublicViewArray(),
            ['progress' => DonationTotals::progressByCategory()],
        ));
    }

    /**
     * Menyimpan donasi ke tabel `donations` — data yang sama dibaca panel admin Filament
     * (Keuangan → Infaq / Pembangunan / Santunan yatim), dengan kolom `source` = website.
     */
    public function store(Request $request)
    {
        $content = DonationPageContent::instance();
        $categoryKeys = collect($content->resolvedCategories())->pluck('key')->all();
        $paymentKeys = collect($content->resolvedPaymentMethods())->pluck('key')->all();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'category' => ['required', Rule::in($categoryKeys)],
            'amount' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $n = Rupiah::parse((string) $value);
                    if ($n < 1) {
                        $fail('Masukkan nominal minimal Rp 1.');
                    }
                },
            ],
            'payment_method' => ['required', 'string', 'max:100', Rule::in($paymentKeys)],
            'receipt' => ['required', 'file', 'max:'.CmsImageUploadDefaults::IMAGE_MAX_KB_DEFAULT, 'mimes:jpg,jpeg,png,pdf'],
        ], [
            'receipt.required' => 'Unggah bukti transfer terlebih dahulu.',
            'receipt.file' => 'Bukti transfer harus berupa file.',
            'receipt.mimes' => 'Bukti transfer hanya boleh JPG, PNG, atau PDF.',
        ]);

        if (! $request->hasFile('receipt')) {
            return back()
                ->withErrors(['receipt' => 'Unggah bukti transfer terlebih dahulu.'])
                ->withInput();
        }

        $receiptPath = $request->file('receipt')->store('receipts', 'public');

        Donation::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'category' => $validated['category'],
            'amount' => Rupiah::parse((string) $validated['amount']),
            'source' => Donation::SOURCE_WEBSITE,
            'payment_method' => $validated['payment_method'],
            'receipt_path' => $receiptPath,
        ]);

        return back()->with('status', 'Terima kasih, donasi Anda telah tercatat.');
    }
}
