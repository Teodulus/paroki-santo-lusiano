<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Family;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Stasi;
use App\Models\User;
use App\Models\Wilayah;
use App\Services\ScopeAccessService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ScopeAccessService $scope): View
    {
        $user = $request->user();
        $allowedWilayah = $scope->allowedWilayahIds($user);
        $allowedLingkungan = $scope->allowedLingkunganIds($user);

        $summary = [
            'stasi' => $scope->allowedStasiIds($user) === null ? Stasi::count() : count($scope->allowedStasiIds($user)),
            'wilayah' => $allowedWilayah === null ? Wilayah::count() : count($allowedWilayah),
            'lingkungan' => $allowedLingkungan === null ? Lingkungan::count() : count($allowedLingkungan),
            'appointments_active' => Appointment::where('status', 'active')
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
                ->count(),
            'people' => $scope->hasGlobalParishAccess($user) ? Person::where('is_active', true)->count() : null,
            'families' => $user->hasPermission('parishioners.view')
                ? Family::where('is_active', true)->when($allowedLingkungan !== null, fn ($q) => $q->whereIn('lingkungan_id', $allowedLingkungan))->count()
                : null,
            'users_active' => $user->hasPermission('users.manage') ? User::where('status', 'active')->count() : null,
        ];

        $distribution = Wilayah::with('stasi')
            ->withCount('lingkungan')
            ->when($allowedWilayah !== null, fn ($q) => $q->whereIn('id', $allowedWilayah))
            ->orderBy('sort_order')
            ->get();

        return view('admin.reports.index', compact('summary', 'distribution'));
    }
}
