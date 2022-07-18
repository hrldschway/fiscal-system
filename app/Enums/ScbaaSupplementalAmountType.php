<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static DEDUCT()
 */
final class ScbaaSupplementalAmountType extends Enum
{
    const ADD    = 'Add';
    const DEDUCT = 'Deduct';
}
