<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OFFICE()
 * @method static static SERVICE()
 */
final class ResponsibilityCenterType extends Enum
{
    const OFFICE = "Office";
    const SERVICE = "Service";
}
