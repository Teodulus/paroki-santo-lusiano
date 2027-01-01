<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\Wilayah;
use App\Services\AuditLogService;
use App\Services\ScopeAccessService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TerritoryManagementController extends Controller
{
    public function __construct(
        private readonly ScopeAccessService $scope,
        private readonly AuditLogService $audit,
    ) {}

    public function hierarchy(Request $request): View
    {
        $user = $request->user();
        $allowedWilayah = $this->scope->allowedWilayahIds($user);
        $allowedStasi = $this->scope->allowedStasiIds($user);

        $mainWilayah = Wilayah::withCount('lingkungan')
            ->where('wilayah_type', 'main_church')
            ->when($allowedWilayah !== null, fn ($q) => $q->whereIn('id', $allowedWilayah))
            ->orderBy('sort_order')
            ->get();

        $stasi = Stasi::with([
            'wilayah' => fn ($q) => $q->withCount('lingkungan')
                ->when($allowedWilayah !== null, fn ($wq) => $wq->whereIn('id', $allowedWilayah))
                ->orderBy('sort_order'),
        ])
            ->when($allowedStasi !== null, fn ($q) => $q->whereIn('id', $allowedStasi))
            ->orderBy('sort_order')
            ->get();

        return view('admin.territory.hierarchy', compact('mainWilayah', 'stasi'));
    }

    public function stasiIndex(Request $request): View
    {
        $allowed = $this->scope->allowedStasiIds($request->user());

        $stasi = Stasi::withCount('wilayah')
            ->when($allowed !== null, fn ($q) => $q->whereIn('id', $allowed))
            ->orderBy('sort_order')
            ->get();

        return view('admin.territory.stasi-index', compact('stasi'));
    }

    public function stasiShow(Request $request, Stasi $stasi): View
    {
        if (! $this->scope->canAccessStasi($request->user(), $stasi)) {
            $this->audit->record('authz.stasi.denied', 'denied', $request->user(), Stasi::class, $stasi->id, 'Akses lintas stasi ditolak.', [], $request);
            abort(403, 'Akses ditolak. Stasi berada di luar cakupan tugas Anda.');
        }

        $stasi->load(['churchLocation', 'wilayah' => fn ($q) => $q->withCount('lingkungan')->orderBy('sort_order')]);

        return view('admin.territory.stasi-show', compact('stasi'));
    }

    public function wilayahIndex(Request $request): View
    {
        $allowed = $this->scope->allowedWilayahIds($request->user());
        $search = trim((string) $request->query('q', ''));

        $wilayah = Wilayah::with('stasi')
            ->withCount(['lingkungan', 'appointments' => fn ($q) => $q->where('status', 'active')])
            ->when($allowed !== null, fn ($q) => $q->whereIn('id', $allowed))
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('sort_order')
            ->paginate(25)
            ->withQueryString();

        return view('admin.territory.wilayah-index', compact('wilayah', 'search'));
    }

    public function wilayahShow(Request $request, Wilayah $wilayah): View
    {
        if (! $this->scope->canAccessWilayah($request->user(), $wilayah)) {
            $this->audit->record('authz.wilayah.denied', 'denied', $request->user(), Wilayah::class, $wilayah->id, 'Akses lintas wilayah ditolak.', [], $request);
            abort(403, 'Akses ditolak. Wilayah berada di luar cakupan tugas Anda.');
        }

        $wilayah->load([
            'stasi',
            'lingkungan' => fn ($q) => $q->orderBy('number'),
            'appointments' => fn ($q) => $q->with(['person', 'position', 'term'])->where('status', 'active'),
        ]);

        return view('admin.territory.wilayah-show', compact('wilayah'));
    }

    public function lingkunganIndex(Request $request): View
    {
        $allowed = $this->scope->allowedLingkunganIds($request->user());
        $search = trim((string) $request->query('q', ''));

        $lingkungan = Lingkungan::with('wilayah.stasi')
            ->withCount(['families', 'appointments' => fn ($q) => $q->where('status', 'active')])
            ->when($allowed !== null, fn ($q) => $q->whereIn('id', $allowed))
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('wilayah', fn ($wq) => $wq->where('name', 'like', "%{$search}%"));
                if (ctype_digit($search)) {
                    $q->orWhere('number', (int) $search);
                }
            })
            ->orderBy('number')
            ->paginate(25)
            ->withQueryString();

        return view('admin.territory.lingkungan-index', compact('lingkungan', 'search'));
    }

    public function lingkunganShow(Request $request, Lingkungan $lingkungan): View
    {
        if (! $this->scope->canAccessLingkungan($request->user(), $lingkungan)) {
            $this->audit->record('authz.lingkungan.denied', 'denied', $request->user(), Lingkungan::class, $lingkungan->id, 'Akses lintas lingkungan ditolak.', [], $request);
            abort(403, 'Akses ditolak. Lingkungan berada di luar cakupan tugas Anda.');
        }

        $lingkungan->load([
            'wilayah.stasi',
            'appointments' => fn ($q) => $q->with(['person', 'position', 'term'])->where('status', 'active'),
            'families' => fn ($q) => $q->where('is_active', true),
        ]);

        return view('admin.territory.lingkungan-show', compact('lingkungan'));
    }
}
