<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Budget()
 * @method static static Accounting()
 * @method static static Treasury()
 * @method static static Mayor's Office()
 */
final class Department extends Enum
{
    const BUDGET = 'Budget';
    const ACCOUNTING = 'Accounting';
    const TREASURY = 'Treasury';
    const MAYORSOFFICE = "Mayor's Office";
}
