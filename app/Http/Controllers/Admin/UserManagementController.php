<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermissionSet;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermissionSet;
use App\Models\UserRole;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $users = User::with(['roleAssignments.role', 'permissionSetAssignments.permissionSet'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    public function show(User $user): View
    {
        $user->load(['roleAssignments.role', 'permissionSetAssignments.permissionSet']);
        $roles = Role::orderBy('name')->get();
        $permissionSets = PermissionSet::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.show', compact('user', 'roles', 'permissionSets'));
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending_verification,active,suspended'],
            'is_verified' => ['required', 'boolean'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'status' => $data['status'],
            'is_verified' => (bool) $data['is_verified'],
            'verified_at' => $data['is_verified'] ? ($user->verified_at ?? now()) : $user->verified_at,
        ]);

        $this->audit->record(
            'user.status_updated',
            'success',
            $request->user(),
            User::class,
            (string) $user->id,
            $data['reason'] ?? null,
            ['status' => $data['status'], 'is_verified' => (bool) $data['is_verified']],
            $request
        );

        return back()->with('success', 'Status akun pengguna berhasil diperbarui.');
    }

    public function assignRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
            'scope_type' => ['required', 'in:system,parish,stasi,wilayah,lingkungan,organization,finance,self,public'],
            'scope_id' => ['nullable', 'string', 'max:64'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $assignment = UserRole::create([
            'user_id' => $user->id,
            'role_id' => $data['role_id'],
            'scope_type' => $data['scope_type'],
            'scope_id' => $data['scope_id'] ?? null,
            'is_active' => true,
            'granted_by' => $request->user()->id,
            'reason' => $data['reason'] ?? null,
        ]);

        $this->audit->record('user.role_assigned', 'success', $request->user(), User::class, (string) $user->id, $data['reason'] ?? null, ['user_role_id' => $assignment->id, 'scope_type' => $data['scope_type'], 'scope_id' => $data['scope_id'] ?? null], $request);

        return back()->with('success', 'Role berhasil ditetapkan.');
    }

    public function revokeRole(Request $request, User $user, UserRole $assignment): RedirectResponse
    {
        abort_unless($assignment->user_id === $user->id, 404);
        $assignment->update(['is_active' => false]);

        $this->audit->record('user.role_revoked', 'success', $request->user(), User::class, (string) $user->id, 'Role dicabut.', ['user_role_id' => $assignment->id], $request);

        return back()->with('success', 'Role berhasil dicabut.');
    }

    public function assignPermissionSet(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'permission_set_id' => ['required', 'exists:permission_sets,id'],
            'scope_type' => ['required', 'in:parish,stasi,wilayah,lingkungan,organization'],
            'scope_id' => ['nullable', 'string', 'max:64'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $assignment = UserPermissionSet::create([
            'user_id' => $user->id,
            'permission_set_id' => $data['permission_set_id'],
            'scope_type' => $data['scope_type'],
            'scope_id' => $data['scope_id'] ?? null,
            'is_active' => true,
            'granted_by' => $request->user()->id,
            'reason' => $data['reason'] ?? null,
        ]);

        $this->audit->record('user.permission_set_assigned', 'success', $request->user(), User::class, (string) $user->id, $data['reason'] ?? null, ['assignment_id' => $assignment->id], $request);

        return back()->with('success', 'Permission set berhasil ditambahkan.');
    }
}
