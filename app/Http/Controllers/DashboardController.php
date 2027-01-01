<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Family;
use App\Models\Lingkungan;
use App\Models\Person;
use App\Models\Stasi;
use App\Models\User;
use App\Models\Wilayah;
use App\Services\ScopeAccessService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, ScopeAccessService $scope): View
    {
        $user = $request->user();

        $activeRoles = $user->roleAssignments()
            ->with('role')
            ->where('is_active', true)
            ->get()
            ->filter(fn ($a) => $a->isCurrentlyValid());

        $activePermissionSets = $user->permissionSetAssignments()
            ->with('permissionSet')
            ->where('is_active', true)
            ->get()
            ->filter(fn ($a) => $a->isCurrentlyValid());

        $stasiIds = $scope->allowedStasiIds($user);
        $wilayahIds = $scope->allowedWilayahIds($user);
        $lingkunganIds = $scope->allowedLingkunganIds($user);

        $stats = [
            'stasi_count' => $stasiIds === null ? Stasi::count() : count($stasiIds),
            'wilayah_count' => $wilayahIds === null ? Wilayah::count() : count($wilayahIds),
            'lingkungan_count' => $lingkunganIds === null ? Lingkungan::count() : count($lingkunganIds),
            'appointments_count' => $user->hasPermission('territorial.view')
                ? Appointment::where('status', 'active')
                    ->when($wilayahIds !== null || $lingkunganIds !== null, function ($q) use ($wilayahIds, $lingkunganIds) {
                        $q->where(function ($sq) use ($wilayahIds, $lingkunganIds) {
                            if ($wilayahIds) {
                                $sq->orWhereIn('wilayah_id', $wilayahIds);
                            }
                            if ($lingkunganIds) {
                                $sq->orWhereIn('lingkungan_id', $lingkunganIds);
                            }
                            if (! $wilayahIds && ! $lingkunganIds) {
                                $sq->whereRaw('1 = 0');
                            }
                        });
                    })
                    ->count()
                : null,
            'people_count' => $user->hasPermission('parishioners.view') && $scope->hasGlobalParishAccess($user)
                ? Person::where('is_active', true)->count()
                : null,
            'families_count' => $user->hasPermission('parishioners.view')
                ? Family::where('is_active', true)
                    ->when($lingkunganIds !== null, fn ($q) => $q->whereIn('lingkungan_id', $lingkunganIds))
                    ->count()
                : null,
            'users_count' => $user->hasPermission('users.manage') ? User::count() : null,
            'duplicate_people_count' => $user->hasPermission('territorial.manage')
                ? Person::where('possible_duplicate', true)->count()
                : null,
        ];

        $recentLogs = $user->hasPermission('audit.view')
            ? AuditLog::latest('created_at')->limit(8)->get()
            : collect();

        $isDkpOnly = $user->hasRole('bendahara_dkp') && ! $scope->hasGlobalParishAccess($user);

        return view('dashboard.index', compact(
            'user',
            'activeRoles',
            'activePermissionSets',
            'recentLogs',
            'stats',
            'isDkpOnly'
        ));
    }
}
