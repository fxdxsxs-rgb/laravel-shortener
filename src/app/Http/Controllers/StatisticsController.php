<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;


class StatisticsController extends Controller
{
    public function show(Link $link): View
    {
        Gate::authorize('view', $link);

        $link->loadCount('clicks');

        $clicks = $link->clicks()
            ->latest('created_at')
            ->paginate(config('shortener.statistics_per_page'));

        return view('links.statistics', [
            'link' => $link,
            'clicks' => $clicks,
        ]);
    }
}
