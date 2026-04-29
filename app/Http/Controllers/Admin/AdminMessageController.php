<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\View\View;

class AdminMessageController extends Controller
{
	public function __invoke(): View
	{
		$messages = ContactMessage::latest()->paginate(20);
		return view('admin.messages', compact('messages'));
	}
}


