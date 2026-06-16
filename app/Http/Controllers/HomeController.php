<?php

namespace App\Http\Controllers;

use App\ViewModels\HomePublicView;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', HomePublicView::data());
    }
}
