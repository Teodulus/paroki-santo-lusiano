<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PublicContentService;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(string $slug, PublicContentService $content): View
    {
        $sections = $content->profileSections();
        abort_unless(isset($sections[$slug]), 404);

        $section = $sections[$slug];

        return view('public.profile.show', compact('slug', 'section', 'sections'));
    }
}
