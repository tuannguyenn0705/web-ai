<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SpotlightController extends Controller
{
    /**
     * Display the dedicated AIApply review & ads landing page.
     */
    public function iapply(Request $request): Response
    {
        return $this->renderSpotlight($request, 'iapply');
    }

    /**
     * Display the dedicated ANARA review & ads landing page.
     */
    public function anara(Request $request): Response
    {
        return $this->renderSpotlight($request, 'anara');
    }

    /**
     * Display the dedicated Typeless review & ads landing page.
     */
    public function typeless(Request $request): Response
    {
        return $this->renderSpotlight($request, 'typeless');
    }

    /**
     * Display the dedicated Meshy AI review & ads landing page.
     */
    public function meshy(Request $request): Response
    {
        return $this->renderSpotlight($request, 'meshy');
    }

    /**
     * Render a hardcoded AI spotlight review page with subdomain canonical/noindex protection.
     */
    protected function renderSpotlight(Request $request, string $key): Response
    {
        $spotlights = config('spotlights.items', []);
        abort_unless(isset($spotlights[$key]), 404);

        $spotlight = $spotlights[$key];
        $otherSpotlights = collect($spotlights)->except($key)->values()->all();
        $isSubdomainRequest = (bool) $request->attributes->get('is_spotlight_subdomain', false);

        $sidebarDeals = Deal::active()
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->latest()
            ->take(2)
            ->get();

        $trendingPosts = Post::published()
            ->with('category')
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

        $response = response()->view('spotlights.'.$key, compact(
            'spotlight',
            'otherSpotlights',
            'sidebarDeals',
            'trendingPosts',
            'isSubdomainRequest'
        ));

        if ($isSubdomainRequest) {
            $response->header('X-Robots-Tag', 'noindex, follow');
        }

        return $response;
    }
}
