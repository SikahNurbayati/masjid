<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Donation;

class DonationController extends Controller
{
	public function index(): View
	{
		return view('donation', [
			'progress' => [
				'infaq' => ['total' => 'Rp 25.000.000', 'donors' => 75, 'percent' => 40],
				'construction' => ['total' => 'Rp 180.000.000', 'donors' => 140, 'percent' => 55],
				'orphans' => ['total' => 'Rp 12.500.000', 'donors' => 52, 'percent' => 30],
			],
			'paymentMethods' => [
				['key' => 'bsi', 'label' => 'BSI - 123456789', 'account' => 'a.n. DKM Masjid'],
				['key' => 'bca', 'label' => 'BCA - 987654321', 'account' => 'a.n. DKM Masjid'],
				['key' => 'qris', 'label' => 'QRIS', 'account' => 'Scan QR di papan informasi'],
			],
			'mosqueName' => 'Masjid Al-Ikhlas',
			'addressShort' => 'Jakarta, Indonesia',
		]);
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'full_name' => ['required','string','max:255'],
			'phone' => ['required','string','max:50'],
			'address' => ['nullable','string','max:500'],
			'category' => ['required','in:infaq,construction,orphans'],
			'payment_method' => ['required','string','max:100'],
			'receipt' => ['nullable','file','max:5120','mimes:jpg,jpeg,png,pdf'],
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
			'payment_method' => $validated['payment_method'],
			'receipt_path' => $receiptPath,
		]);

		return back()->with('status', 'Terima kasih, donasi Anda telah tercatat.');
	}
}


