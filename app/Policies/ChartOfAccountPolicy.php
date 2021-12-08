<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ChartOfAccount;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChartOfAccountPolicy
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
        if ($user->can('chart_of_accounts_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ChartOfAccount $chartOfAccount)
    {
        if ($user->can('chart_of_accounts_show')) {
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
        if ($user->can('chart_of_accounts_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ChartOfAccount $chartOfAccount)
    {
        if ($user->can('chart_of_accounts_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ChartOfAccount $chartOfAccount)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ChartOfAccount $chartOfAccount)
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
     * @param  \App\Models\ChartOfAccount  $chartOfAccount
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ChartOfAccount $chartOfAccount)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }
}
