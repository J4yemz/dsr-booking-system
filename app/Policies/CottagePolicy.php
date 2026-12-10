<?php

namespace App\Policies;

use App\Models\Cottage;
use App\Models\User;

class CottagePolicy
{
    /**
     * Determine whether the user can manage cottages.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can create cottages.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the cottage.
     */
    public function update(User $user, Cottage $cottage): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the cottage.
     */
    public function delete(User $user, Cottage $cottage): bool
    {
        return $user->isAdmin();
    }
}
