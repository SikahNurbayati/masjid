<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Support\CmsImageUploadDefaults;
use App\Support\DonationTotals;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(): View
    {
        return view('donation', [
            'progress' => DonationTotals::progressByCategory(),
            'paymentMethods' => [
                ['key' => 'bsi', 'label' => 'BSI - 123456789', 'account' => 'a.n. DKM Masjid'],
                ['key' => 'bca', 'label' => 'BCA - 987654321', 'account' => 'a.n. DKM Masjid'],
                ['key' => 'qris', 'label' => 'QRIS', 'account' => 'Scan QR di papan informasi'],
            ],
        ]);
    }

    /**
     * Menyimpan donasi ke tabel `donations` — data yang sama dibaca panel admin Filament
     * (Keuangan → Infaq / Pembangunan / Santunan yatim), dengan kolom `source` = website.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'category' => ['required', 'in:infaq,construction,orphans'],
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
            'payment_method' => ['required', 'string', 'max:100', 'in:bsi,bca,qris,transfer,cash'],
            'receipt' => ['nullable', 'file', 'max:'.CmsImageUploadDefaults::IMAGE_MAX_KB_DEFAULT, 'mimes:jpg,jpeg,png,pdf'],
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }

        Donation::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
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
