<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AppropriationSource;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AppropriationSourcePolicy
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
        if ($user->can('appropriation_sources_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, AppropriationSource $appropriationSource)
    {
        if ($user->can('appropriation_sources_show')) {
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
        if ($user->can('appropriation_sources_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, AppropriationSource $appropriationSource)
    {
        if ($user->can('appropriation_sources_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, AppropriationSource $appropriationSource)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, AppropriationSource $appropriationSource)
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
     * @param  \App\Models\AppropriationSource  $appropriationSource
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, AppropriationSource $appropriationSource)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    public function exportAppropriationSourcesReport(User $user)
    {
        if ($user->can('export_appropriation_sources_report')) {
            return true;
        }
    }
}
