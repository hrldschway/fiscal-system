<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static FOR_APPROVAL()
 * @method static static APPROVED()
 * @method static static REJECTED()
 * @method static static DELETED()
 */
final class AroState extends Enum
{
    const FOR_APPROVAL  =   'For Approval';
    const APPROVED      =   'Approved';
    const REJECTED      =   'Rejected';
    const DELETED       =   'Deleted';
}
