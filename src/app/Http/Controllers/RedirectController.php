<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Services\ClickTrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(
        string $shortCode,
        Request $request,
        ClickTrackingService $clickTrackingService,
    ): RedirectResponse {
        $link = Link::query()
            ->where('short_code', $shortCode)
            ->firstOrFail();

        $clickTrackingService->track(
            link: $link,
            ipAddress: $request->ip(),
        );

        return redirect()->away($link->original_url);
    }
}
