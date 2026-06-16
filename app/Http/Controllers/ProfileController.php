<?php

namespace App\Http\Controllers;

use App\Models\ProfilePageContent;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __invoke(): View
    {
        return view('profile', ProfilePageContent::instance()->toPublicViewArray());
    }
}
