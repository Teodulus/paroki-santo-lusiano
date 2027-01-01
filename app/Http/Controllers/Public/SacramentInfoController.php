<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicContentService;
use Illuminate\View\View;

class SacramentInfoController extends Controller
{
    public function index(PublicContentService $content): View
    {
        $sacraments = $content->sacraments();

        return view('public.sacraments.index', compact('sacraments'));
    }

    public function show(string $slug, PublicContentService $content): View
    {
        $sacraments = $content->sacraments();
        abort_unless(isset($sacraments[$slug]), 404);

        $item = $sacraments[$slug];

        return view('public.sacraments.show', compact('slug', 'item', 'sacraments'));
    }
}
