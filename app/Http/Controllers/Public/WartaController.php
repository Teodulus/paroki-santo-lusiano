<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WartaController extends Controller
{
    public function index(): View
    {
        $editions = DB::table('warta_editions')
            ->where('status', 'published')
            ->orderByDesc('publish_date')
            ->paginate(12);

        return view('public.warta.index', compact('editions'));
    }
}
