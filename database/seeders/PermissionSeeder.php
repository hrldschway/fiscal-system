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
            'attach_user_roles',
            'attach_user_boards',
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
            'export_accounting_report',
            'export_appropriation_sources_report',
            'export_summary_transactions',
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
            'print_allotment_release_orders',
            'print_allotment_releases_report',
            'print_appropriation_adjustments_report',
            'print_appropriation_sources_report',
            'print_augmentation_report',
            'print_obligations',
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

        $this->command->info('Generating Permissions.');

        $this->command->withProgressBar($permissions, function ($permission) {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        });

        $this->command->newLine();
        $this->command->info('Successfully Generated Permissions.');
        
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
            'export_accounting_report',
            'export_appropriation_sources_report',
            'export_summary_transactions',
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
            'print_allotment_release_orders',
            'print_allotment_releases_report',
            'print_appropriation_adjustments_report',
            'print_appropriation_sources_report',
            'print_augmentation_report',
            'print_obligations',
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
            'users_edit',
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
            'export_accounting_report',
            'export_summary_transactions',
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
            'print_summary_transactions',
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
            'users_edit',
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
            'export_accounting_report',
            'export_summary_transactions',
            'print_summary_transactions',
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
            'users_edit',
            'vouchers_access',
            'vouchers_show',
            'vouchers_create',
            'vouchers_edit',
            'vouchers_delete',
        ];

        $this->givePermissionsToTreasuryRoles($treasuryPermissions);

        // Give Permissions to Admin Roles
        $adminPermissions = [
            'users_create',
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
        // Budget Admin
        $budgetAdmin = Role::firstOrCreate(['name' => UserRole::BUDGET_ADMIN]);

        $this->command->newLine();
        $this->command->info('Assigning admin permissions to Budget Admin Role.');

        $this->command->withProgressBar($permissions, function ($permission) use ($budgetAdmin) {
            $budgetAdmin->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned admin permissions to Budget Admin Role.');

        // Accounting Admin
        $accountingAdmin = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_ADMIN]);

        $this->command->newLine();
        $this->command->info('Assigning admin permissions to Accounting Admin Role.');

        $this->command->withProgressBar($permissions, function ($permission) use ($accountingAdmin) {
            $accountingAdmin->givePermissionTo($permission);
        });
        
        $this->command->newLine();
        $this->command->info('Successfully assigned admin permissions to Accounting Admin Role.');

        // Treasury Admin
        $treasuryAdmin = Role::firstOrCreate(['name' => UserRole::TREASURY_ADMIN]);

        $this->command->newLine();
        $this->command->info('Assigning admin permissions to Treasury Admin Role.');

        $this->command->withProgressBar($permissions, function ($permission) use ($treasuryAdmin) {
            $treasuryAdmin->givePermissionTo($permission);
        });
        
        $this->command->newLine();
        $this->command->info('Successfully assigned admin permissions to Treasury Admin Role.');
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

        $this->command->newLine();
        $this->command->info('Assigning permissions to Budget Admin Role.');

        $this->command->withProgressBar($budgetPermissions, function ($permission) use ($budgetAdmin) {
            $budgetAdmin->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Budget Admin Role.');
        
        $this->checkRolePermissions($budgetAdmin, $budgetPermissions);
        
        // Budget Officer
        $budgetOfficer = Role::firstOrCreate(['name' => UserRole::BUDGET_OFFICER]);

        $this->command->newLine();
        $this->command->info('Assigning permissions to Budget Officer Role.');

        $this->command->withProgressBar($budgetPermissions, function ($permission) use ($budgetOfficer) {
            $budgetOfficer->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Budget Officer Role.');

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

        $this->command->newLine();
        $this->command->info('Assigning permissions to Accounting Admin Role.');

        $this->command->withProgressBar($accountingPermissions, function ($permission) use ($accountingAdmin) {
            $accountingAdmin->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Accounting Admin Role.');
        
        $this->checkRolePermissions($accountingAdmin, $accountingPermissions);

        // Accounting Officer
        $accountingOfficer = Role::firstOrCreate(['name' => UserRole::ACCOUNTING_OFFICER]);

        $this->command->newLine();
        $this->command->info('Assigning permissions to Accounting Officer Role.');

        $this->command->withProgressBar($accountingPermissions, function ($permission) use ($accountingOfficer) {
            $accountingOfficer->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Accounting Officer Role.');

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

        $this->command->newLine();
        $this->command->info('Assigning permissions to Treasury Admin Role.');

        $this->command->withProgressBar($treasuryPermissions, function ($permission) use ($treasuryAdmin) {
            $treasuryAdmin->givePermissionTo($permission);
        });

        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Treasury Admin Role.');
        
        $this->checkRolePermissions($treasuryAdmin, $treasuryPermissions);

        // Treasury Officer
        $treasuryOfficer = Role::firstOrCreate(['name' => UserRole::TREASURY_OFFICER]);

        $this->command->newLine();
        $this->command->info('Assigning permissions to Treasury Officer Role.');

        $this->command->withProgressBar($treasuryPermissions, function ($permission) use ($treasuryOfficer) {
            $treasuryOfficer->givePermissionTo($permission);
        });
        
        $this->command->newLine();
        $this->command->info('Successfully assigned permissions to Treasury Officer Role.');

        $this->command->newLine();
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
