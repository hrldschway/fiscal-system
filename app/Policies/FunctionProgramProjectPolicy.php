<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\FunctionProgramProject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FunctionProgramProjectPolicy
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
     * @param  \App\Models\Employee  $employee
     * @return mixed
     */
    public function view(User $user, employee $employee)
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
     * @param  \App\Models\FunctionProgramProject  $functionProgramProject
     * @return mixed
     */
    public function update(User $user, FunctionProgramProject $functionProgramProject)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

     /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FunctionProgramProject  $functionProgramProject
     * @return mixed
     */
    public function delete(User $user, FunctionProgramProject $functionProgramProject)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\FunctionProgramProject  $functionProgramProject
     * @return mixed
     */
    public function restore(User $user, FunctionProgramProject $functionProgramProject)
    {
        return $user->isSuperAdmin() || $user->isBudgetOfficer() || $user->isAccountingOfficer() || $user->isTreasuryOfficer();
    }

     /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Employee  $functionProgramProject
     * @return mixed
     */
    public function forceDelete(User $user, FunctionProgramProject $functionProgramProject)
    {
        return $user->isSuperAdmin();
    }
}
