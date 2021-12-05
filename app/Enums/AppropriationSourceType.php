<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ANNUAL_BUDGET()
 * @method static static SUPPLEMENTAL_BUDGET()
 */
final class AppropriationSourceType extends Enum
{
    const ANNUAL_BUDGET       = 'Annual Budget';
    const SUPPLEMENTAL_BUDGET = 'Supplemental Budget';
}
