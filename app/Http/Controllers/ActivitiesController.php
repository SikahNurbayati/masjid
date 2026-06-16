<?php

namespace App\Http\Controllers;

use App\Models\ActivitiesPageContent;
use Illuminate\View\View;

class ActivitiesController extends Controller
{
    public function __invoke(): View
    {
        return view('activities', ActivitiesPageContent::instance()->toIndexViewArray());
    }

    public function show(string $type, string $id): View
    {
        $page = ActivitiesPageContent::instance();
        $item = $page->findItem($type, $id);
        abort_if($item === null, 404);

        return view('activity-detail', [
            'type' => $type,
            'item' => $item,
        ]);
    }
}
