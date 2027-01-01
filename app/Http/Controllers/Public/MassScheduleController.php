<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ChurchLocation;
use App\Services\PublicContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $schedules = DB::table('mass_schedules as m')
            ->join('church_locations as l', 'l.id', '=', 'm.church_location_id')
            ->join('mass_types as t', 't.id', '=', 'm.mass_type_id')
            ->select('m.*', 'l.name as location_name', 'l.code as location_code', 't.name as type_name')
            ->where('m.status', 'published')
            ->when($selectedLocation !== '', fn ($q) => $q->where('l.code', $selectedLocation))
            ->when($selectedDay !== '', fn ($q) => $q->where('m.day_name', $selectedDay))
            ->when($selectedType !== '', fn ($q) => $q->where('t.name', $selectedType))
            ->orderBy('m.schedule_date')
            ->orderBy('m.start_time')
            ->get();

        $englishMass = $content->englishMassBaseline();

        return view('public.mass.index', compact(
            'locations',
            'selectedLocation',
            'selectedDay',
            'selectedType',
            'englishMass',
            'schedules'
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
