<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use App\Services\LinkCreationService;
use App\Exceptions\ShortCodeGenerationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LinkController extends Controller
{
    public function index(Request $request): View
    {
        $links = $request->user()
            ->links()
            ->withCount('clicks')
            ->latest('created_at')
            ->paginate(config('shortener.links_per_page'));

        return view('links.index', compact('links'));
    }

    public function store(
        StoreLinkRequest $request,
        LinkCreationService $linkCreationService,
    ): RedirectResponse {
        try {
            $linkCreationService->create(
                userId: $request->user()->id,
                originalUrl: $request->validated('original_url'),
            );
        } catch (ShortCodeGenerationException $e) {
            Log::warning('Не удалось сгенерировать короткую ссылку: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Не удалось создать ссылку. Попробуйте ещё раз позже.');
        }

        return to_route('links.index')
            ->with('success', 'Ссылка успешно создана.');
    }

    public function destroy(Link $link): RedirectResponse
    {
        Gate::authorize('delete', $link);
        $link->delete();
        return to_route('links.index')
            ->with('success', 'Ссылка удалена.');
    }
}
