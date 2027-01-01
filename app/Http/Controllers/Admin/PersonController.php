<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Services\AuditLogService;
use App\Services\ScopeAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function __construct(
        private readonly ScopeAccessService $scope,
        private readonly AuditLogService $audit,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $allowedLingkungan = $this->scope->allowedLingkunganIds($user);
        $allowedWilayah = $this->scope->allowedWilayahIds($user);
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'active');

        $people = Person::with(['currentAddress.lingkungan', 'contacts'])
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when(! $this->scope->hasGlobalParishAccess($user), function ($q) use ($allowedLingkungan, $allowedWilayah) {
                $q->where(function ($sq) use ($allowedLingkungan, $allowedWilayah) {
                    if ($allowedLingkungan) {
                        $sq->orWhereHas('addresses', fn ($aq) => $aq->whereIn('lingkungan_id', $allowedLingkungan));
                        $sq->orWhereHas('appointments', fn ($apq) => $apq->whereIn('lingkungan_id', $allowedLingkungan));
                    }
                    if ($allowedWilayah) {
                        $sq->orWhereHas('appointments', fn ($apq) => $apq->whereIn('wilayah_id', $allowedWilayah));
                    }
                    if (! $allowedLingkungan && ! $allowedWilayah) {
                        $sq->whereRaw('1 = 0');
                    }
                });
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('full_name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.people.index', compact('people', 'search', 'status'));
    }

    public function create(): View
    {
        $lingkungan = Lingkungan::with('wilayah')->orderBy('number')->get();

        return view('admin.people.create', compact('lingkungan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:200'],
            'gender' => ['nullable', 'in:L,P'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'date'],
            'marital_status' => ['nullable', 'string', 'max:40'],
            'membership_status' => ['nullable', 'in:active,moved,deceased,temporary'],
            'joined_at' => ['nullable', 'date'],
            'lingkungan_id' => ['nullable', 'uuid', 'exists:lingkungan,id'],
            'address_text' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
        ], [
            'full_name.required' => 'Nama lengkap umat wajib diisi.',
        ]);

        $code = 'UMT-'.strtoupper(Str::random(8));
        $normalized = mb_strtolower(trim($data['full_name']));
        $dupExists = Person::where('normalized_name', $normalized)->exists();

        $person = Person::create([
            'code' => $code,
            'full_name' => $data['full_name'],
            'normalized_name' => $normalized,
            'gender' => $data['gender'] ?? null,
            'birth_place' => $data['birth_place'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'marital_status' => $data['marital_status'] ?? null,
            'membership_status' => $data['membership_status'] ?? 'active',
            'joined_at' => $data['joined_at'] ?? null,
            'possible_duplicate' => $dupExists,
            'duplicate_group_key' => $dupExists ? 'DUP-'.Str::slug($normalized) : null,
            'verification_status' => 'pending_confirmation',
            'is_active' => true,
        ]);

        if (! empty($data['lingkungan_id']) || ! empty($data['address_text'])) {
            $person->addresses()->create([
                'lingkungan_id' => $data['lingkungan_id'] ?? null,
                'address_text' => $data['address_text'] ?? null,
                'start_date' => now()->toDateString(),
                'is_current' => true,
            ]);
        }

        if (! empty($data['phone'])) {
            $person->contacts()->create(['contact_type' => 'phone', 'value' => $data['phone'], 'is_primary' => true, 'is_public' => false]);
        }
        if (! empty($data['email'])) {
            $person->contacts()->create(['contact_type' => 'email', 'value' => $data['email'], 'is_primary' => empty($data['phone']), 'is_public' => false]);
        }

        $this->audit->record(
            action: 'person.created',
            result: 'success',
            actor: $request->user(),
            entityType: Person::class,
            entityId: $person->id,
            metadata: ['code' => $person->code],
            request: $request,
        );

        return redirect()->route('admin.people.show', $person)->with('success', 'Data umat berhasil disimpan.');
    }

    public function show(Request $request, Person $person): View
    {
        $this->authorizePersonRead($request, $person);

        $person->load([
            'addresses.lingkungan.wilayah',
            'contacts',
            'familyMemberships.family.lingkungan',
            'appointments.position',
            'appointments.wilayah',
            'appointments.lingkungan',
            'appointments.term',
        ]);

        return view('admin.people.show', compact('person'));
    }

    public function edit(Request $request, Person $person): View
    {
        $this->authorizePersonRead($request, $person);
        $person->load(['currentAddress', 'contacts']);
        $lingkungan = Lingkungan::with('wilayah')->orderBy('number')->get();

        return view('admin.people.edit', compact('person', 'lingkungan'));
    }

    public function update(Request $request, Person $person): RedirectResponse
    {
        $this->authorizePersonRead($request, $person);
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:200'],
            'gender' => ['nullable', 'in:L,P'],
            'birth_place' => ['nullable', 'string', 'max:120'],
            'birth_date' => ['nullable', 'date'],
            'marital_status' => ['nullable', 'string', 'max:40'],
            'membership_status' => ['required', 'in:active,moved,deceased,temporary'],
            'joined_at' => ['nullable', 'date'],
        ]);

        $person->update([
            ...$data,
            'normalized_name' => mb_strtolower(trim($data['full_name'])),
        ]);

        $this->audit->record(
            action: 'person.updated',
            result: 'success',
            actor: $request->user(),
            entityType: Person::class,
            entityId: $person->id,
            metadata: ['code' => $person->code],
            request: $request,
        );

        return redirect()->route('admin.people.show', $person)->with('success', 'Data umat berhasil diperbarui.');
    }

    public function deactivate(Request $request, Person $person): RedirectResponse
    {
        $this->authorizePersonRead($request, $person);
        $person->update(['is_active' => false]);

        $this->audit->record(
            action: 'person.deactivated',
            result: 'success',
            actor: $request->user(),
            entityType: Person::class,
            entityId: $person->id,
            reason: 'Penonaktifan data umat oleh petugas berwenang.',
            request: $request,
        );

        return redirect()->route('admin.people.index')->with('success', 'Data umat telah dinonaktifkan (riwayat tetap tersimpan).');
    }

    private function authorizePersonRead(Request $request, Person $person): void
    {
        $user = $request->user();
        if ($this->scope->hasGlobalParishAccess($user)) {
            return;
        }

        $allowedLing = $this->scope->allowedLingkunganIds($user) ?? [];
        $allowedWil = $this->scope->allowedWilayahIds($user) ?? [];

        $hasAccess = $person->addresses()->whereIn('lingkungan_id', $allowedLing)->exists()
            || $person->appointments()->whereIn('lingkungan_id', $allowedLing)->exists()
            || $person->appointments()->whereIn('wilayah_id', $allowedWil)->exists();

        if (! $hasAccess) {
            $this->audit->record('authz.person.denied', 'denied', $user, Person::class, $person->id, 'IDOR/akses lintas cakupan ditolak.', [], $request);
            abort(403, 'Akses ditolak. Data umat berada di luar cakupan wilayah Anda.');
        }
    }
}
