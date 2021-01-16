<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SUPER_ADMIN()
 * @method static static BUDGET_ADMIN()
 * @method static static ACCOUNTING_ADMIN()
 * @method static static TREASURY_ADMIN()
 * @method static static MAYORSOFFICE_ADMIN()
 * @method static static EMPLOYEE()
 * @method static static CONTRACTOR()
 * @method static static BUDGET_OFFICER()
 * @method static static ACCOUNTING_OFFICER()
 * @method static static TREASURY_OFFICER()
 * @method static static MAYORS_OFFICE_OFFICER()
 */
final class UserRole extends Enum
{
    const SUPER_ADMIN = "Super Admin";
    const BUDGET_ADMIN = "Budget Admin";
    const ACCOUNTING_ADMIN = "Accounting Admin";
    const TREASURY_ADMIN = "Treasury Admin";
    const MAYORSOFFICE_ADMIN = "Mayors Office Admin";
    const EMPLOYEE = "Employee";
    const CONTRACTOR = "Contractor";
    const BUDGET_OFFICER = "Budget Officer";
    const ACCOUNTING_OFFICER = "Accounting Officer";
    const TREASURY_OFFICER = "Treasury Officer";
    const MAYORS_OFFICE_OFFICER = "Mayor's Office Officer";
}
