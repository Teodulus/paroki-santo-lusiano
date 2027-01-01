<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\PermissionSet;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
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

        $recentLogs = $user->hasPermission('audit.view')
            ? AuditLog::latest('created_at')->limit(10)->get()
            : collect();

        $stats = [
            'roles_count' => Role::count(),
            'permission_sets_count' => PermissionSet::count(),
            'user_roles_count' => $activeRoles->count(),
            'user_sets_count' => $activePermissionSets->count(),
        ];

        return view('dashboard.index', compact(
            'user',
            'activeRoles',
            'activePermissionSets',
            'recentLogs',
            'stats'
        ));
    }
}
