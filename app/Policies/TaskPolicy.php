<?php

namespace App\Policies;

use App\Enums\Department;
use App\Enums\UserRole;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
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
        if ($user->can('tasks_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function view(User $user, Task $task)
    {
        if ($user->can('tasks_show')) {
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
        if ($user->can('tasks_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function update(User $user, Task $task)
    {
        if ($user->can('tasks_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function delete(User $user, Task $task)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function restore(User $user, Task $task)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function forceDelete(User $user, Task $task)
    {
        return $user->hasRole(UserRole::SUPER_ADMIN);
    }

    public function assignBudgetReviewers(User $user, Task $task)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::BUDGET_ADMIN,
            UserRole::BUDGET_OFFICER,
        ]) || $task->board->department == Department::BUDGET();
    }

    public function assignAccountingReviewers(User $user, Task $task)
    {
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::ACCOUNTING_ADMIN,
            UserRole::ACCOUNTING_OFFICER,
        ]) || $task->board->department == Department::ACCOUNTING();
    }

    public function assignTreasuryReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isTreasuryOfficer() || $task->board->department == Department::TREASURY();
        
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::TREASURY_ADMIN,
            UserRole::TREASURY_OFFICER,
        ]) || $task->board->department == Department::TREASURY();
    }

    public function assignMayorsOfficeReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isMayorsOfficeOfficer() || $task->board->department == Department::MAYORS_OFFICE();
        
        return $user->hasAnyRole([
            UserRole::SUPER_ADMIN,
            UserRole::MAYORS_OFFICE_OFFICER,
            UserRole::MAYORSOFFICE_ADMIN,
        ]) || $task->board->department == Department::MAYORS_OFFICE();
    }
}
