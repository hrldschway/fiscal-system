<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CHEQUE()
 * @method static static CASH()
 * @method static static TRANSFER()
 */
final class ModeOfPaymentType extends Enum
{
    const CHEQUE   =   'Cheque';
    const CASH      =   'Cash';
    const TRANSFER  =   'Transfer';
}
