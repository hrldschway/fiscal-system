<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Creditor;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CreditorPolicy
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
        if ($user->can('creditors_access')) {
            return true;
        }
    }

      /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Creditor  $creditor
     * @return mixed
     */
    public function view(User $user, Creditor $creditor)
    {
        if ($user->can('creditors_show')) {
            return true;
        }
    }

     /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('creditors_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Creditor  $creditor
     * @return mixed
     */
    public function update(User $user, Creditor $creditor)
    {
        if ($user->can('creditors_edit')) {
            return true;
        }
    }

     /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Creditor  $creditor
     * @return mixed
     */
    public function delete(User $user, Creditor $creditor)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Creditor  $creditor
     * @return mixed
     */
    public function restore(User $user, Creditor $creditor)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_OFFICER,
            UserRole::ACCOUNTING_OFFICER,
            UserRole::TREASURY_OFFICER
        ]);
    }

     /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Creditor  $creditor
     * @return mixed
     */
    public function forceDelete(User $user, Creditor $creditor)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }
}
