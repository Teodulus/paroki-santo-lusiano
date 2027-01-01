<?php

namespace App\Http\Controllers\Admin\Ops;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(): View
    {
        $activities = DB::table('activities as a')
            ->join('activity_categories as c', 'c.id', '=', 'a.activity_category_id')
            ->select('a.*', 'c.name as category_name')
            ->orderByDesc('a.starts_at')
            ->paginate(20);

        $categories = DB::table('activity_categories')->where('is_active', true)->get();

        return view('admin.ops.activities.index', compact('activities', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'activity_category_id' => ['required', 'uuid', 'exists:activity_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'organizer_name' => ['nullable', 'string', 'max:150'],
            'starts_at' => ['required', 'date'],
            'quota' => ['nullable', 'integer', 'min:1'],
        ]);

        $id = (string) Str::uuid();
        DB::table('activities')->insert([
            'id' => $id,
            'activity_category_id' => $data['activity_category_id'],
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(5)),
            'description' => $data['description'] ?? null,
            'organizer_name' => $data['organizer_name'] ?? null,
            'starts_at' => $data['starts_at'],
            'quota' => $data['quota'] ?? null,
            'status' => 'draft',
            'is_registration_open' => true,
            'created_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('activity.created', 'success', $request->user(), 'activity', $id, null, ['title' => $data['title']], $request);

        return back()->with('success', 'Kegiatan baru berhasil dibuat.');
    }

    public function register(Request $request, string $id): RedirectResponse
    {
        $activity = DB::table('activities')->where('id', $id)->first();
        abort_unless($activity, 404);

        $data = $request->validate([
            'participant_name' => ['required', 'string', 'max:200'],
            'contact_email' => ['required', 'email', 'max:150'],
        ]);

        if ($activity->quota !== null) {
            $count = DB::table('activity_registrations')->where('activity_id', $id)->where('status', 'registered')->count();
            if ($count >= $activity->quota) {
                return back()->withErrors(['participant_name' => 'Kuota peserta kegiatan sudah penuh.']);
            }
        }

        $exists = DB::table('activity_registrations')->where('activity_id', $id)->where('contact_email', $data['contact_email'])->exists();
        if ($exists) {
            return back()->withErrors(['contact_email' => 'Email tersebut sudah terdaftar pada kegiatan ini.']);
        }

        $regId = (string) Str::uuid();
        DB::table('activity_registrations')->insert([
            'id' => $regId,
            'activity_id' => $id,
            'user_id' => $request->user()->id,
            'participant_name' => $data['participant_name'],
            'contact_email' => $data['contact_email'],
            'status' => 'registered',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->audit->record('activity.registered', 'success', $request->user(), 'activity_registration', $regId, null, ['activity_id' => $id], $request);

        return back()->with('success', 'Peserta berhasil didaftarkan.');
    }

    public function checkIn(Request $request, string $registrationId): RedirectResponse
    {
        $reg = DB::table('activity_registrations')->where('id', $registrationId)->first();
        abort_unless($reg, 404);

        DB::table('activity_attendances')->updateOrInsert(
            ['activity_registration_id' => $registrationId],
            [
                'id' => DB::table('activity_attendances')->where('activity_registration_id', $registrationId)->value('id') ?? (string) Str::uuid(),
                'attendance_status' => 'present',
                'checked_in_at' => now(),
                'recorded_by' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return back()->with('success', 'Kehadiran peserta tercatat.');
    }
}
