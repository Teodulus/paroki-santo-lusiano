<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicContentService;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(PublicContentService $content): View
    {
        $communities = $content->communities();

        return view('public.communities.index', compact('communities'));
    }

    public function show(string $slug, PublicContentService $content): View
    {
        $communities = $content->communities();
        abort_unless(isset($communities[$slug]), 404);

        $community = $communities[$slug];

        return view('public.communities.show', compact('slug', 'community', 'communities'));
    }
}
