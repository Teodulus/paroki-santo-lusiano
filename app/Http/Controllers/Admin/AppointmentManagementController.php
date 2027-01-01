<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentTerm;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Position;
use App\Models\Wilayah;
use App\Services\AuditLogService;
use App\Services\ScopeAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentManagementController extends Controller
{
    public function __construct(
        private readonly ScopeAccessService $scope,
        private readonly AuditLogService $audit,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $allowedWilayah = $this->scope->allowedWilayahIds($user);
        $allowedLingkungan = $this->scope->allowedLingkunganIds($user);
        $search = trim((string) $request->query('q', ''));
        $level = (string) $request->query('level', '');
        $status = (string) $request->query('status', 'active');

        $appointments = Appointment::with(['person', 'position', 'term', 'wilayah.stasi', 'lingkungan.wilayah'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($level === 'wilayah', fn ($q) => $q->whereNotNull('wilayah_id'))
            ->when($level === 'lingkungan', fn ($q) => $q->whereNotNull('lingkungan_id'))
            ->when($allowedWilayah !== null || $allowedLingkungan !== null, function ($q) use ($allowedWilayah, $allowedLingkungan) {
                $q->where(function ($sq) use ($allowedWilayah, $allowedLingkungan) {
                    if ($allowedWilayah) {
                        $sq->orWhereIn('wilayah_id', $allowedWilayah);
                    }
                    if ($allowedLingkungan) {
                        $sq->orWhereIn('lingkungan_id', $allowedLingkungan);
                    }
                    if (! $allowedWilayah && ! $allowedLingkungan) {
                        $sq->whereRaw('1 = 0');
                    }
                });
            })
            ->when($search !== '', fn ($q) => $q->whereHas('person', fn ($pq) => $pq->where('full_name', 'like', "%{$search}%")))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.appointments.index', compact('appointments', 'search', 'level', 'status'));
    }

    public function create(): View
    {
        $people = Person::where('is_active', true)->orderBy('full_name')->limit(200)->get();
        $positions = Position::where('is_active', true)->orderBy('unit_level')->orderBy('sort_order')->get();
        $terms = AppointmentTerm::orderByDesc('start_date')->get();
        $wilayah = Wilayah::orderBy('sort_order')->get();
        $lingkungan = Lingkungan::orderBy('number')->get();

        return view('admin.appointments.create', compact('people', 'positions', 'terms', 'wilayah', 'lingkungan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'person_id' => ['required', 'uuid', 'exists:people,id'],
            'position_id' => ['required', 'uuid', 'exists:positions,id'],
            'term_id' => ['required', 'uuid', 'exists:appointment_terms,id'],
            'wilayah_id' => ['nullable', 'uuid', 'exists:wilayah,id'],
            'lingkungan_id' => ['nullable', 'uuid', 'exists:lingkungan,id'],
            'term_start' => ['required', 'date'],
            'term_end' => ['required', 'date', 'after_or_equal:term_start'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (empty($data['wilayah_id']) && empty($data['lingkungan_id'])) {
            return back()->withInput()->withErrors(['wilayah_id' => 'Pilih salah satu: Wilayah atau Lingkungan.']);
        }
        if (! empty($data['wilayah_id']) && ! empty($data['lingkungan_id'])) {
            return back()->withInput()->withErrors(['wilayah_id' => 'Penugasan hanya boleh menargetkan Wilayah atau Lingkungan, bukan keduanya.']);
        }

        $appointment = Appointment::create([
            ...$data,
            'status' => 'active',
            'verification_status' => 'verified',
        ]);

        $this->audit->record(
            action: 'appointment.created',
            result: 'success',
            actor: $request->user(),
            entityType: Appointment::class,
            entityId: $appointment->id,
            metadata: ['person_id' => $appointment->person_id, 'position_id' => $appointment->position_id],
            request: $request,
        );

        return redirect()->route('admin.appointments.index')->with('success', 'Penugasan pengurus berhasil ditambahkan.');
    }

    public function end(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update([
            'status' => 'ended',
            'term_end' => now()->toDateString(),
            'notes' => trim(($appointment->notes ? $appointment->notes.' | ' : '').'Diakhiri secara administratif pada '.now()->toDateString()),
        ]);

        $this->audit->record(
            action: 'appointment.ended',
            result: 'success',
            actor: $request->user(),
            entityType: Appointment::class,
            entityId: $appointment->id,
            reason: 'Penugasan pengurus diakhiri (histori dipertahankan).',
            request: $request,
        );

        return back()->with('success', 'Penugasan diakhiri. Histori kepengurusan tetap tersimpan.');
    }

    public function duplicates(): View
    {
        $duplicates = Person::with(['appointments.position', 'appointments.wilayah', 'appointments.lingkungan'])
            ->where('possible_duplicate', true)
            ->orderBy('normalized_name')
            ->paginate(30);

        return view('admin.appointments.duplicates', compact('duplicates'));
    }
}
