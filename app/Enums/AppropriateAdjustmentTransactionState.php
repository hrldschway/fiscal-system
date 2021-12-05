<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ADD()
 * @method static static SUBTRACT()
 */
final class AppropriateAdjustmentTransactionState extends Enum
{
    const ADD        =   'Add';
    const SUBTRACT   =   'Subtract';
}
