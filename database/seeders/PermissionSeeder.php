<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'appropriation_adjustments_access',
            'appropriation_adjustments_show',
            'appropriation_adjustments_create',
            'appropriation_adjustments_edit',
            'appropriation_adjustments_delete',
            'appropriation_sources_access',
            'appropriation_sources_show',
            'appropriation_sources_create',
            'appropriation_sources_edit',
            'appropriation_sources_delete',
            'augmentations_access',
            'augmentations_show',
            'augmentations_create',
            'augmentations_edit',
            'augmentations_delete',
            'cards_access',
            'cards_show',
            'cards_create',
            'cards_edit',
            'cards_delete',
            'chart_of_accounts_access',
            'chart_of_accounts_show',
            'chart_of_accounts_create',
            'chart_of_accounts_edit',
            'chart_of_accounts_delete',
            'checklists_access',
            'checklists_show',
            'checklists_create',
            'checklists_edit',
            'checklists_delete',
            'creditors_access',
            'creditors_show',
            'creditors_create',
            'creditors_edit',
            'creditors_delete',
            'employees_access',
            'employees_show',
            'employees_create',
            'employees_edit',
            'employees_delete',
            'function_program_projects_access',
            'function_program_projects_show',
            'function_program_projects_create',
            'function_program_projects_edit',
            'function_program_projects_delete',
            'responsibility_centers_access',
            'responsibility_centers_show',
            'responsibility_centers_create',
            'responsibility_centers_edit',
            'responsibility_centers_delete',
            'responsibility_center_types_access',
            'responsibility_center_types_show',
            'responsibility_center_types_create',
            'responsibility_center_types_edit',
            'responsibility_center_types_delete',
            'tasks_access',
            'tasks_show',
            'tasks_create',
            'tasks_edit',
            'tasks_show',
            'users_access',
            'users_show',
            'users_create',
            'users_edit',
            'users_delete',
        ];

        foreach ($permissions as $permission)   {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }
        
        $this->checkPermissions($permissions);

        // Gets all permissions via Gate::before rule; see AuthServiceProvider
        Role::firstOrCreate(['name' => 'Super Admin']);

        // Get User Roles
        $budgetAdmin = Role::firstOrCreate(['name' => UserRole::BUDGET_ADMIN]);
        $accountingAdmin = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_ADMIN]);
        $treasuryAdmin = Role::firstOrCreate(['name' => UserRole::TREASURY_ADMIN]);
        $mayorsOfficeAdmin = Role::firstOrCreate(['name' => UserRole::MAYORSOFFICE_ADMIN]);
        $employee = Role::firstOrCreate(['name' => UserRole::EMPLOYEE]);
        $contractor = Role::firstOrCreate(['name' => UserRole::CONTRACTOR]);
        $budgetOfficer = Role::firstOrCreate(['name' => UserRole::BUDGET_OFFICER]);
        $accountingOfficer = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_OFFICER]);
        $treasuryOfficer = Role::firstOrCreate(['name' => UserRole::TREASURY_OFFICER]);
        $mayorsOfficeOfficer = Role::firstOrCreate(['name' => UserRole::MAYORS_OFFICE_OFFICER]);

        // Give Permissions to Budget Officer
        $budgetOfficerPermissions = [
            'checklists_access',
            'checklists_show',
            'checklists_create',
            'checklists_edit',
            'creditors_access',
            'creditors_show',
            'creditors_create',
            'creditors_edit',
            'employees_access',
            'employees_show',
            'employees_create',
            'employees_edit',
        ];

        foreach ($budgetOfficerPermissions as $permission)   {
            $budgetOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($budgetOfficer, $budgetOfficerPermissions);

        // Give Permissions to Accounting Officer
        $accountingOfficerPermissions = [
            'checklists_access',
            'checklists_show',
            'checklists_create',
            'checklists_edit',
            'creditors_access',
            'creditors_show',
            'creditors_create',
            'creditors_edit',
            'employees_access',
            'employees_show',
            'employees_create',
            'employees_edit',
        ];

        foreach ($accountingOfficerPermissions as $permission)   {
            $accountingOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($accountingOfficer, $accountingOfficerPermissions);

        // Give Permissions to Treasury Officer
        $treasuryOfficerPermissions = [
            'checklists_access',
            'checklists_show',
            'checklists_create',
            'checklists_edit',
            'creditors_access',
            'creditors_show',
            'creditors_create',
            'creditors_edit',
            'employees_access',
            'employees_show',
            'employees_create',
            'employees_edit',
        ];

        foreach ($treasuryOfficerPermissions as $permission)   {
            $treasuryOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($treasuryOfficer, $treasuryOfficerPermissions);
    }

    /**
     * Check if permissions exists then revoke permission to role
     *
     * @return void
     */
    private function checkRolePermissions($role, $permissions)
    {
        $invalidPermissions = Permission::whereNotIn('name', $permissions)->get();
        
        foreach ($invalidPermissions as $invalidPermission) {
            $role->revokePermissionTo($invalidPermission);
        }
    }

    /**
     * Check if permission exists
     *
     * @param [type] $permissions
     * @return void
     */
    private function checkPermissions($permissions)
    {
        Permission::whereNotIn('name', $permissions)->delete();
    }
}
