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
            'allotment_classes_access',
            'allotment_classes_show',
            'allotment_classes_create',
            'allotment_classes_edit',
            'allotment_classes_delete',
            'allotment_release_orders_access',
            'allotment_release_orders_show',
            'allotment_release_orders_create',
            'allotment_release_orders_edit',
            'allotment_release_orders_delete',
            'allotment_release_order_items_access',
            'allotment_release_order_items_show',
            'allotment_release_order_items_create',
            'allotment_release_order_items_edit',
            'allotment_release_order_items_delete',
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
            'boards_access',
            'boards_show',
            'boards_create',
            'boards_edit',
            'boards_delete',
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
            'fund_accounts_access',
            'fund_accounts_show',
            'fund_accounts_create',
            'fund_accounts_edit',
            'fund_accounts_delete',
            'fund_account_items_access',
            'fund_account_items_show',
            'fund_account_items_create',
            'fund_account_items_edit',
            'fund_account_items_delete',
            'print_accounting_report',
            'print_appropriation_sources_report',
            'print_saaob_report',
            'print_summary_transactions',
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
            'revisions_access',
            'revisions_show',
            'revisions_create',
            'revisions_edit',
            'revisions_delete',
            'signatories_access',
            'signatories_show',
            'signatories_create',
            'signatories_edit',
            'signatories_delete',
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
            'vouchers_access',
            'vouchers_show',
            'vouchers_create',
            'vouchers_edit',
            'vouchers_delete',
        ];

        foreach ($permissions as $permission)   {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        }
        
        $this->checkPermissions($permissions);

        // Gets all permissions via Gate::before rule; see AuthServiceProvider
        Role::firstOrCreate(['name' => 'Super Admin']);

        // Give Permissions to Budget
        $budgetPermissions = [
            'allotment_classes_access',
            'allotment_classes_show',
            'allotment_classes_create',
            'allotment_classes_edit',
            'allotment_classes_delete',
            'allotment_release_orders_access',
            'allotment_release_orders_show',
            'allotment_release_orders_create',
            'allotment_release_orders_edit',
            'allotment_release_orders_delete',
            'allotment_release_order_items_access',
            'allotment_release_order_items_show',
            'allotment_release_order_items_create',
            'allotment_release_order_items_edit',
            'allotment_release_order_items_delete',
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
            'boards_access',
            'boards_show',
            'boards_create',
            'boards_edit',
            'boards_delete',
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
            'fund_accounts_access',
            'fund_accounts_show',
            'fund_accounts_create',
            'fund_accounts_edit',
            'fund_accounts_delete',
            'fund_account_items_access',
            'fund_account_items_show',
            'fund_account_items_create',
            'fund_account_items_edit',
            'fund_account_items_delete',
            'print_appropriation_sources_report',
            'print_saaob_report',
            'print_summary_transactions',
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
            'revisions_access',
            'revisions_show',
            'revisions_create',
            'revisions_edit',
            'revisions_delete',
        ];

        $this->givePermissionsToBudgetRoles($budgetPermissions);

        // Give Permissions to Accounting
        $accountingPermissions = [
            'boards_access',
            'boards_show',
            'boards_create',
            'boards_edit',
            'boards_delete',
            'cards_access',
            'cards_show',
            'cards_create',
            'cards_edit',
            'cards_delete',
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
            'print_accounting_report',
            'print_summary_transactions',
            'vouchers_access',
            'vouchers_show',
            'vouchers_create',
            'vouchers_edit',
            'vouchers_delete',
        ];

        $this->givePermissionsToAccountingRoles($accountingPermissions);

        // Give Permissions to Treasury
        $treasuryPermissions = [
            'boards_access',
            'boards_show',
            'boards_create',
            'boards_edit',
            'boards_delete',
            'cards_access',
            'cards_show',
            'cards_create',
            'cards_edit',
            'cards_delete',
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
            'print_summary_transactions',
        ];

        $this->givePermissionsToTreasuryRoles($treasuryPermissions);

        // Give Permissions to Admin Roles
        $adminPermissions = [
            'boards_access',
            'boards_show',
            'boards_create',
            'boards_edit',
            'boards_delete',
            'checklists_access',
            'checklists_show',
            'checklists_create',
            'checklists_edit',
            'checklists_delete',
            'signatories_access',
            'signatories_show',
            'signatories_create',
            'signatories_edit',
            'signatories_delete',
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

        $this->givePermissionsToAdmins($adminPermissions);
    }

    /**
     * Give permissions to admin roles
     *
     * @param [type] $permissions
     * @return void
     */
    private function givePermissionsToAdmins($permissions)
    {
        $budgetAdmin = Role::firstOrCreate(['name' => UserRole::BUDGET_ADMIN]);
        $accountingAdmin = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_ADMIN]);
        $treasuryAdmin = Role::firstOrCreate(['name' => UserRole::TREASURY_ADMIN]);
        
        // Budget Admin
        foreach ($permissions as $permission)   {
            $budgetAdmin->givePermissionTo($permission);
        }

        // Accounting Admin
        foreach ($permissions as $permission)   {
            $accountingAdmin->givePermissionTo($permission);
        }

        // Treasury Admin
        foreach ($permissions as $permission)   {
            $treasuryAdmin->givePermissionTo($permission);
        }
    }

    /**
     * Give Permissions to Budget Roles
     *
     * @param [type] $budgetPermissions
     * @return void
     */
    private function givePermissionsToBudgetRoles($budgetPermissions)
    {
        // Budget Admin
        $budgetAdmin = Role::firstOrCreate(['name' => UserRole::BUDGET_ADMIN]);

        foreach ($budgetPermissions as $permission)   {
            $budgetAdmin->givePermissionTo($permission);
        }
        
        $this->checkRolePermissions($budgetAdmin, $budgetPermissions);

        // Budget Officer
        $budgetOfficer = Role::firstOrCreate(['name' => UserRole::BUDGET_OFFICER]);

        foreach ($budgetPermissions as $permission)   {
            $budgetOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($budgetOfficer, $budgetPermissions);
    }

    /**
     * Give Permissions to Accounting Roles
     *
     * @param [type] $accountingPermissions
     * @return void
     */
    private function givePermissionsToAccountingRoles($accountingPermissions)
    {
        // Accounting Admin
        $accountingAdmin = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_ADMIN]);

        foreach ($accountingPermissions as $permission)   {
            $accountingAdmin->givePermissionTo($permission);
        }
        
        $this->checkRolePermissions($accountingAdmin, $accountingPermissions);

        // Accounting Officer
        $accountingOfficer = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_OFFICER]);

        foreach ($accountingPermissions as $permission)   {
            $accountingOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($accountingOfficer, $accountingPermissions);
    }

    /**
     * Give Permissions to Treasury Roles
     *
     * @param [type] $treasuryPermissions
     * @return void
     */
    private function givePermissionsToTreasuryRoles($treasuryPermissions)
    {
        // Treasury Admin
        $treasuryAdmin = Role::firstOrCreate(['name' => UserRole::TREASURY_ADMIN]);

        foreach ($treasuryPermissions as $permission)   {
            $treasuryAdmin->givePermissionTo($permission);
        }
        
        $this->checkRolePermissions($treasuryAdmin, $treasuryPermissions);

        // Treasury Officer
        $treasuryOfficer = Role::firstOrCreate(['name' => UserRole::TREASURY_OFFICER]);

        foreach ($treasuryPermissions as $permission)   {
            $treasuryOfficer->givePermissionTo($permission);
        }

        $this->checkRolePermissions($treasuryOfficer, $treasuryPermissions);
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
}
