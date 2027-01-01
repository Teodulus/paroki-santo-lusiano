<?php

namespace App\Services;

use App\Models\Lingkungan;
use App\Models\Stasi;
use App\Models\User;
use App\Models\Wilayah;

/**
 * Resolusi cakupan akses hierarkis Stasi -> Wilayah -> Lingkungan.
 * Digunakan oleh seluruh Controller Dashboard Tahap 4 untuk mencegah IDOR
 * lintas wilayah/stasi/lingkungan (bukan sekadar menyembunyikan menu UI).
 */
class ScopeAccessService
{
    public function hasGlobalParishAccess(User $user): bool
    {
        if (! $user->isActiveAndVerified()) {
            return false;
        }

        return $user->hasRole('super_admin')
            || $user->hasRole('pastor_paroki')
            || $user->hasRole('sekretariat');
    }

    /**
     * Kembalikan array UUID stasi yang boleh diakses, atau null jika akses global.
     */
    public function allowedStasiIds(User $user): ?array
    {
        if ($this->hasGlobalParishAccess($user)) {
            return null;
        }

        $ids = [];
        foreach ($this->activeRoleAssignments($user) as $a) {
            if ($a->scope_type === 'stasi' && $a->scope_id) {
                $ids[] = (string) $a->scope_id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Kembalikan array UUID wilayah yang boleh diakses, atau null jika akses global.
     */
    public function allowedWilayahIds(User $user): ?array
    {
        if ($this->hasGlobalParishAccess($user)) {
            return null;
        }

        $stasiIds = [];
        $wilayahIds = [];
        $lingkunganIds = [];

        foreach ($this->activeRoleAssignments($user) as $a) {
            if (! $a->scope_id) {
                continue;
            }
            if ($a->scope_type === 'stasi') {
                $stasiIds[] = (string) $a->scope_id;
            } elseif ($a->scope_type === 'wilayah') {
                $wilayahIds[] = (string) $a->scope_id;
            } elseif ($a->scope_type === 'lingkungan') {
                $lingkunganIds[] = (string) $a->scope_id;
            }
        }

        if ($stasiIds) {
            $fromStasi = Wilayah::whereIn('stasi_id', $stasiIds)->pluck('id')->all();
            $wilayahIds = array_merge($wilayahIds, $fromStasi);
        }

        if ($lingkunganIds) {
            $fromLing = Lingkungan::whereIn('id', $lingkunganIds)->pluck('wilayah_id')->all();
            $wilayahIds = array_merge($wilayahIds, $fromLing);
        }

        return array_values(array_unique($wilayahIds));
    }

    /**
     * Kembalikan array UUID lingkungan yang boleh diakses, atau null jika akses global.
     */
    public function allowedLingkunganIds(User $user): ?array
    {
        if ($this->hasGlobalParishAccess($user)) {
            return null;
        }

        $stasiIds = [];
        $wilayahIds = [];
        $lingkunganIds = [];

        foreach ($this->activeRoleAssignments($user) as $a) {
            if (! $a->scope_id) {
                continue;
            }
            if ($a->scope_type === 'stasi') {
                $stasiIds[] = (string) $a->scope_id;
            } elseif ($a->scope_type === 'wilayah') {
                $wilayahIds[] = (string) $a->scope_id;
            } elseif ($a->scope_type === 'lingkungan') {
                $lingkunganIds[] = (string) $a->scope_id;
            }
        }

        if ($stasiIds) {
            $stasiWilayah = Wilayah::whereIn('stasi_id', $stasiIds)->pluck('id')->all();
            $wilayahIds = array_merge($wilayahIds, $stasiWilayah);
        }

        if ($wilayahIds) {
            $fromWilayah = Lingkungan::whereIn('wilayah_id', array_unique($wilayahIds))->pluck('id')->all();
            $lingkunganIds = array_merge($lingkunganIds, $fromWilayah);
        }

        return array_values(array_unique($lingkunganIds));
    }

    public function canAccessStasi(User $user, Stasi|string $stasi): bool
    {
        $allowed = $this->allowedStasiIds($user);
        if ($allowed === null) {
            return true;
        }
        $id = $stasi instanceof Stasi ? $stasi->id : $stasi;

        return in_array((string) $id, $allowed, true);
    }

    public function canAccessWilayah(User $user, Wilayah|string $wilayah): bool
    {
        $allowed = $this->allowedWilayahIds($user);
        if ($allowed === null) {
            return true;
        }
        $id = $wilayah instanceof Wilayah ? $wilayah->id : $wilayah;

        return in_array((string) $id, $allowed, true);
    }

    public function canAccessLingkungan(User $user, Lingkungan|string $lingkungan): bool
    {
        $allowed = $this->allowedLingkunganIds($user);
        if ($allowed === null) {
            return true;
        }
        $id = $lingkungan instanceof Lingkungan ? $lingkungan->id : $lingkungan;

        return in_array((string) $id, $allowed, true);
    }

    private function activeRoleAssignments(User $user)
    {
        return $user->roleAssignments()
            ->where('is_active', true)
            ->get()
            ->filter(fn ($a) => $a->isCurrentlyValid());
    }
}
