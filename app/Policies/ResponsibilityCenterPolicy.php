<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\ResponsibilityCenter;
use Illuminate\Auth\Access\HandlesAuthorization;

class ResponsibilityCenterPolicy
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
        if ($user->can('responsibility_centers_access')) {
            return true;
        }
    }

      /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ResponsibilityCenter  $responsibilityCenter
     * @return mixed
     */
    public function view(User $user, ResponsibilityCenter $responsibilityCenter)
    {
        if ($user->can('responsibility_centers_show')) {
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
        if ($user->can('responsibility_centers_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ResponsibilityCenter  $responsibilityCenter
     * @return mixed
     */
    public function update(User $user, ResponsibilityCenter $responsibilityCenter)
    {
        if ($user->can('responsibility_centers_edit')) {
            return true;
        }
    }

     /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ResponsibilityCenter  $responsibilityCenter
     * @return mixed
     */
    public function delete(User $user, ResponsibilityCenter $responsibilityCenter)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ResponsibilityCenter  $responsibilityCenter
     * @return mixed
     */
    public function restore(User $user, ResponsibilityCenter $responsibilityCenter)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
        ]);
    }

     /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ResponsibilityCenter  $responsibilityCenter
     * @return mixed
     */
    public function forceDelete(User $user, ResponsibilityCenter $responsibilityCenter)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }
}
