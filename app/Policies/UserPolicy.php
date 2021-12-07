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
        if ($user->can('users_access')) {
            return true;
        }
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
        if ($user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::TREASURY_ADMIN,
            ])) {
            if ($user->can('users_show')) {
                return true;
            };
        }

        if ($user->can('users_show') && $user->id === $model->id) {
            return true;
        };
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        if ($user->can('users_create')) {
            return true;
        }
    }

    public function update(User $user, User $model)
    {
        if ($user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::TREASURY_ADMIN,
            ])) {
            if ($user->can('users_edit')) {
                return true;
            };
        }

        if ($user->can('users_edit') && $user->id === $model->id) {
            return true;
        };
    }

    public function delete(User $user, User $model)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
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
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    public function forceDelete(User $user, User $model)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    public function attachRole(User $user, User $model)
    {
        if ($user->can('attach_user_roles')) {
            return true;
        }
    }

    public function attachAnyRole(User $user, User $model)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::TREASURY_ADMIN,
        ]);
    }

    public function attachBoard(User $user, User $model)
    {
        if ($user->can('attach_user_boards')) {
            return true;
        }
    }
}
