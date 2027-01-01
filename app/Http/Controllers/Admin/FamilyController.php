<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Services\AuditLogService;
use App\Services\ScopeAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function __construct(
        private readonly ScopeAccessService $scope,
        private readonly AuditLogService $audit,
    ) {}

    public function index(Request $request): View
    {
        $allowed = $this->scope->allowedLingkunganIds($request->user());
        $search = trim((string) $request->query('q', ''));

        $families = Family::with('lingkungan.wilayah')
            ->withCount('members')
            ->when($allowed !== null, fn ($q) => $q->whereIn('lingkungan_id', $allowed))
            ->when($search !== '', fn ($q) => $q->where('family_code', 'like', "%{$search}%")->orWhere('current_address', 'like', "%{$search}%"))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.families.index', compact('families', 'search'));
    }

    public function create(): View
    {
        $lingkungan = Lingkungan::with('wilayah')->orderBy('number')->get();

        return view('admin.families.create', compact('lingkungan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lingkungan_id' => ['required', 'uuid', 'exists:lingkungan,id'],
            'current_address' => ['nullable', 'string', 'max:500'],
        ]);

        $family = Family::create([
            'family_code' => 'KEL-'.strtoupper(Str::random(8)),
            'lingkungan_id' => $data['lingkungan_id'],
            'current_address' => $data['current_address'] ?? null,
            'verification_status' => 'pending_confirmation',
            'is_active' => true,
        ]);

        $this->audit->record('family.created', 'success', $request->user(), Family::class, $family->id, null, ['family_code' => $family->family_code], $request);

        return redirect()->route('admin.families.show', $family)->with('success', 'Data keluarga berhasil dibuat.');
    }

    public function show(Request $request, Family $family): View
    {
        if (! $this->scope->canAccessLingkungan($request->user(), $family->lingkungan_id)) {
            $this->audit->record('authz.family.denied', 'denied', $request->user(), Family::class, $family->id, 'Akses keluarga lintas lingkungan ditolak.', [], $request);
            abort(403, 'Akses ditolak. Keluarga berada di luar cakupan lingkungan Anda.');
        }

        $family->load(['lingkungan.wilayah.stasi', 'members.person']);
        $lingkungan = Lingkungan::with('wilayah')->orderBy('number')->get();
        $people = Person::where('is_active', true)->orderBy('full_name')->limit(200)->get();

        return view('admin.families.show', compact('family', 'lingkungan', 'people'));
    }

    public function addMember(Request $request, Family $family): RedirectResponse
    {
        if (! $this->scope->canAccessLingkungan($request->user(), $family->lingkungan_id)) {
            $this->audit->record('authz.family.denied', 'denied', $request->user(), Family::class, $family->id, 'Akses ubah keluarga lintas lingkungan ditolak.', [], $request);
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'person_id' => ['required', 'uuid', 'exists:people,id'],
            'relation_type' => ['required', 'in:head,spouse,child,parent,other'],
        ]);

        FamilyMember::updateOrCreate(
            [
                'family_id' => $family->id,
                'person_id' => $data['person_id'],
                'relation_type' => $data['relation_type'],
            ],
            ['start_date' => now()->toDateString(), 'is_current' => true]
        );

        $this->audit->record('family.member_added', 'success', $request->user(), Family::class, $family->id, null, $data, $request);

        return back()->with('success', 'Anggota keluarga berhasil ditambahkan.');
    }

    public function moveLingkungan(Request $request, Family $family): RedirectResponse
    {
        if (! $this->scope->canAccessLingkungan($request->user(), $family->lingkungan_id)) {
            $this->audit->record('authz.family.denied', 'denied', $request->user(), Family::class, $family->id, 'Akses pindah keluarga lintas lingkungan ditolak.', [], $request);
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'lingkungan_id' => ['required', 'uuid', 'exists:lingkungan,id'],
            'current_address' => ['nullable', 'string', 'max:500'],
        ]);

        $oldLingkungan = $family->lingkungan_id;
        $family->update($data);

        $this->audit->record(
            'family.moved_lingkungan',
            'success',
            $request->user(),
            Family::class,
            $family->id,
            'Perpindahan lingkungan keluarga.',
            ['from' => $oldLingkungan, 'to' => $data['lingkungan_id']],
            $request
        );

        return back()->with('success', 'Perpindahan lingkungan keluarga berhasil dicatat.');
    }
}
