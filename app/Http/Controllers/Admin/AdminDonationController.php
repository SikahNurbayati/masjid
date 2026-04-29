<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\View\View;

class AdminDonationController extends Controller
{
	public function __invoke(): View
	{
		$donations = Donation::latest()->paginate(20);
		return view('admin.donations', compact('donations'));
	}
}


