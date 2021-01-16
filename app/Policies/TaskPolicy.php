<?php

namespace App\Policies;

use App\Enums\Department;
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
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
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
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Task  $task
     * @return mixed
     */
    public function update(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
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
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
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
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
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
        return $user->isSuperAdmin();
    }

    public function assignBudgetReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $task->board->department == Department::BUDGET();
    }

    public function assignAccountingReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isAccountingOfficer() || $task->board->department == Department::ACCOUNTING();
    }

    public function assignTreasuryReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isTreasuryOfficer() || $task->board->department == Department::TREASURY();
    }

    public function assignMayorsOfficeReviewers(User $user, Task $task)
    {
        return $user->isSuperAdmin() || $user->isMayorsOfficeOfficer() || $task->board->department == Department::MAYORS_OFFICE();
    }
}
