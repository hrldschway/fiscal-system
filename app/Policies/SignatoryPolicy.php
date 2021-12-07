<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Signatory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SignatoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        if ($user->can('signatories_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Signatory $signatory)
    {
        if ($user->can('signatories_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->can('signatories_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Signatory $signatory)
    {
        if ($user->can('signatories_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Signatory $signatory)
    {
        if ($user->can('signatories_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Signatory $signatory)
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
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Signatory $signatory)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }
}
