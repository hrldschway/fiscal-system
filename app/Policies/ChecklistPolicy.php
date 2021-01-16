<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Checklist;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChecklistPolicy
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
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function view(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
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

    /**
     * Determine whether the user can view edit form.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function edit(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function update(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function delete(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function restore(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Checklist  $checklist
     * @return mixed
     */
    public function forceDelete(User $user, Checklist $checklist)
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }
}
