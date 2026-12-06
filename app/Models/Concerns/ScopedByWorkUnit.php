<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait ScopedByWorkUnit
{
    /**
     * Scope query results to the user's assigned work unit when applicable.
     */
    public function scopeForUser(Builder $query, ?User $user): Builder
    {
        if ($user && $user->hasUnitScope()) {
            return $query->where($this->getTable() . '.unit_kerja', $user->unit_kerja);
        }

        return $query;
    }

    /**
     * Determine whether the given user is allowed to access this record's unit.
     */
    public function belongsToUserUnit(?User $user): bool
    {
        if (!$user || !$user->hasUnitScope()) {
            return true;
        }

        return $this->unit_kerja === $user->unit_kerja;
    }
}
