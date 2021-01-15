<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function view(User $user, User $model)
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    public function edit(User $user, User $model)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    public function update(User $user, User $model)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    public function delete(User $user, User $model)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return mixed
     */
    public function restore(User $user, User $model)
    {
        // return $user->isSuperAdmin();
        return true;
    }

    public function forceDelete(User $user, User $model)
    {
        return $user->isSuperAdmin();
    }

    public function attachRole(User $user, User $model, Role $role)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    public function attachAnyRole(User $user, User $model)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }
}
