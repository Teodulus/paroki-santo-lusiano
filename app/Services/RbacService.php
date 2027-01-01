<?php

namespace App\Services;

use App\Models\User;

class RbacService
{
    /**
     * Scope global yang mencakup seluruh unit di bawah paroki.
     */
    private const GLOBAL_SCOPES = ['system', 'parish'];

    /**
     * Cek apakah user memiliki role inti tertentu yang aktif & masih berlaku.
     */
    public function hasRole(User $user, string $roleCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        if (! $user->isActiveAndVerified()) {
            return false;
        }

        $assignments = $user->roleAssignments()
            ->with('role')
            ->where('is_active', true)
            ->get();

        foreach ($assignments as $assignment) {
            if (! $assignment->isCurrentlyValid() || $assignment->role?->code !== $roleCode) {
                continue;
            }

            if ($this->matchesScope($assignment->scope_type, $assignment->scope_id, $scopeType, $scopeId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah user memiliki permission set tambahan (mis. komsos_editor, liturgy_coordinator).
     */
    public function hasPermissionSet(User $user, string $setCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        if (! $user->isActiveAndVerified()) {
            return false;
        }

        $assignments = $user->permissionSetAssignments()
            ->with('permissionSet')
            ->where('is_active', true)
            ->get();

        foreach ($assignments as $assignment) {
            if (
                ! $assignment->isCurrentlyValid()
                || ! $assignment->permissionSet?->is_active
                || $assignment->permissionSet?->code !== $setCode
            ) {
                continue;
            }

            if ($this->matchesScope($assignment->scope_type, $assignment->scope_id, $scopeType, $scopeId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolusi izin efektif:
     * 1. Akun wajib aktif & terverifikasi (default deny).
     * 2. Explicit DENY override selalu menang terhadap grant mana pun.
     * 3. Super Admin memiliki seluruh izin sistem (audit tetap berjalan).
     * 4. Izin = (Role Inti ∩ Scope) ∪ (Permission Set ∩ Scope) ∪ (Explicit ALLOW ∩ Scope).
     */
    public function hasPermission(User $user, string $permissionCode, ?string $scopeType = null, ?string $scopeId = null): bool
    {
        if (! $user->isActiveAndVerified()) {
            return false;
        }

        // Explicit DENY selalu menang (termasuk terhadap kombinasi permission set)
        $overrides = $user->permissionOverrides()
            ->with('permission')
            ->where('is_active', true)
            ->get();

        foreach ($overrides as $override) {
            if (! $override->isCurrentlyValid() || $override->permission?->code !== $permissionCode) {
                continue;
            }

            if (
                $override->effect === 'deny'
                && $this->overrideMatchesScope($override->scope_type, $override->scope_id, $scopeType, $scopeId)
            ) {
                return false;
            }
        }

        // Super Admin
        if ($this->hasRole($user, 'super_admin')) {
            return true;
        }

        // Grant dari 10 Role Inti
        $roleAssignments = $user->roleAssignments()
            ->with('role.permissions')
            ->where('is_active', true)
            ->get();

        foreach ($roleAssignments as $assignment) {
            if (! $assignment->isCurrentlyValid()) {
                continue;
            }

            if (! $this->matchesScope($assignment->scope_type, $assignment->scope_id, $scopeType, $scopeId)) {
                continue;
            }

            if ($assignment->role?->permissions->contains('code', $permissionCode)) {
                return true;
            }
        }

        // Grant dari Permission Set (mis. komsos_editor, liturgy_coordinator)
        $setAssignments = $user->permissionSetAssignments()
            ->with('permissionSet.permissions')
            ->where('is_active', true)
            ->get();

        foreach ($setAssignments as $assignment) {
            if (! $assignment->isCurrentlyValid() || ! $assignment->permissionSet?->is_active) {
                continue;
            }

            if (! $this->matchesScope($assignment->scope_type, $assignment->scope_id, $scopeType, $scopeId)) {
                continue;
            }

            if ($assignment->permissionSet?->permissions->contains('code', $permissionCode)) {
                return true;
            }
        }

        // Explicit ALLOW override
        foreach ($overrides as $override) {
            if (! $override->isCurrentlyValid() || $override->permission?->code !== $permissionCode) {
                continue;
            }

            if (
                $override->effect === 'allow'
                && $this->overrideMatchesScope($override->scope_type, $override->scope_id, $scopeType, $scopeId)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Cek apakah cakupan assignment (role/permission set) mencakup target yang diminta.
     */
    public function matchesScope(string $assignedType, ?string $assignedId, ?string $targetType, ?string $targetId): bool
    {
        if ($targetType === null) {
            return true;
        }

        if (in_array($assignedType, self::GLOBAL_SCOPES, true)) {
            return true;
        }

        if ($assignedType !== $targetType) {
            return false;
        }

        if ($targetId === null) {
            return true;
        }

        return $assignedId !== null && (string) $assignedId === (string) $targetId;
    }

    private function overrideMatchesScope(?string $overrideType, ?string $overrideId, ?string $targetType, ?string $targetId): bool
    {
        if ($overrideType === null) {
            return true;
        }

        if ($targetType === null) {
            return true;
        }

        if ($overrideType !== $targetType) {
            return false;
        }

        if ($overrideId === null) {
            return true;
        }

        return $targetId !== null && (string) $overrideId === (string) $targetId;
    }
}
