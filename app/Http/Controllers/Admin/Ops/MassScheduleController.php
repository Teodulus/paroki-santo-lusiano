<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Models\ChurchLocation;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MassScheduleController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(
            $user && ($user->hasPermission('mass_schedule.manage') || $user->hasPermission('mass_schedule.verify')),
            403,
            'Anda tidak memiliki izin mengakses daftar jadwal Misa.'
        );

        $schedules = DB::table('mass_schedules as m')
            ->join('church_locations as l', 'l.id', '=', 'm.church_location_id')
            ->join('mass_types as t', 't.id', '=', 'm.mass_type_id')
            ->select('m.*', 'l.name as location_name', 't.name as type_name')
            ->orderByDesc('m.schedule_date')
            ->orderBy('m.start_time')
            ->paginate(20);

        $locations = ChurchLocation::where('is_active', true)->orderBy('code')->get();
        $types = DB::table('mass_types')->where('is_active', true)->get();

        return view('admin.ops.mass.index', compact('schedules', 'locations', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'church_location_id' => ['required', 'uuid', 'exists:church_locations,id'],
            'mass_type_id' => ['required', 'uuid', 'exists:mass_types,id'],
            'schedule_date' => ['required', 'date'],
            'day_name' => ['required', 'string', 'max:20'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'language' => ['required', 'in:id,en'],
            'celebrant_name' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Cek bentrok jadwal di lokasi yang sama
        $locationConflict = DB::table('mass_schedules')
            ->where('church_location_id', $data['church_location_id'])
            ->where('schedule_date', $data['schedule_date'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($data) {
                $q->where('start_time', '<', $data['end_time'])
                    ->where('end_time', '>', $data['start_time']);
            })
            ->exists();

        if ($locationConflict) {
            return back()->withInput()->withErrors(['start_time' => 'Jadwal bentrok dengan perayaan lain di lokasi dan jam yang sama.']);
        }

        // Cek bentrok imam di dua lokasi pada waktu yang sama
        if (! empty($data['celebrant_name'])) {
            $priestConflict = DB::table('mass_schedules')
                ->where('celebrant_name', $data['celebrant_name'])
                ->where('schedule_date', $data['schedule_date'])
                ->where('status', '!=', 'cancelled')
                ->where(function ($q) use ($data) {
                    $q->where('start_time', '<', $data['end_time'])
                        ->where('end_time', '>', $data['start_time']);
                })
                ->exists();

            if ($priestConflict) {
                return back()->withInput()->withErrors(['celebrant_name' => 'Imam sudah ditugaskan di lokasi lain pada rentang waktu yang sama.']);
            }
        }

        $id = (string) Str::uuid();
        DB::table('mass_schedules')->insert([
            'id' => $id,
            ...$data,
            'status' => 'draft',
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('mass_schedule.created', 'success', $request->user(), 'mass_schedule', $id, null, $data, $request);

        return back()->with('success', 'Jadwal Misa berhasil disimpan sebagai draf.');
    }

    public function publish(Request $request, string $id): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('mass_schedule.verify'), 403);
        DB::table('mass_schedules')->where('id', $id)->update(['status' => 'published', 'updated_at' => now()]);
        $this->audit->record('mass_schedule.published', 'success', $request->user(), 'mass_schedule', $id, null, [], $request);

        return back()->with('success', 'Jadwal Misa telah disahkan dan dipublikasikan.');
    }
}
