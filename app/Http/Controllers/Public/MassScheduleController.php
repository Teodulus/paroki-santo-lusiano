<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ChurchLocation;
use App\Services\PublicContentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MassScheduleController extends Controller
{
    public function index(Request $request, PublicContentService $content): View
    {
        $selectedLocation = (string) $request->query('lokasi', '');
        $selectedDay = (string) $request->query('hari', '');
        $selectedType = (string) $request->query('jenis', '');

        $locations = ChurchLocation::with('locationType')
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $englishMass = $content->englishMassBaseline();

        return view('public.mass.index', compact(
            'locations',
            'selectedLocation',
            'selectedDay',
            'selectedType',
            'englishMass'
        ));
    }

    public function englishMass(PublicContentService $content): View
    {
        $englishMass = $content->englishMassBaseline();

        return view('public.mass.english', compact('englishMass'));
    }

    public function priests(): View
    {
        return view('public.mass.priests');
    }
}
