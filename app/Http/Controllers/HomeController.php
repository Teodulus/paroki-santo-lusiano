<?php

namespace App\Http\Controllers;

use App\Models\ChurchLocation;
use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\Wilayah;
use App\Services\PublicContentService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(PublicContentService $content): View
    {
        $counts = [
            'stasi' => Stasi::where('is_active', true)->count(),
            'wilayah' => Wilayah::where('is_active', true)->count(),
            'lingkungan' => Lingkungan::where('is_active', true)->count(),
            'kapel' => ChurchLocation::where('code', 'like', 'LOC-KP-%')->where('is_active', true)->count(),
        ];

        $stasi = Stasi::withCount('wilayah')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $sacraments = array_slice($content->sacraments(), 0, 4, true);

        return view('home', compact('counts', 'stasi', 'sacraments'));
    }
}
