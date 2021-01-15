<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Approved()
 * @method static static InProgress()
 * @method static static Suspended()
 */
final class CardState extends Enum
{
    const APPROVED =   'Approved';
    const INPROGRESS =   'In Progress';
    const SUSPENDED = 'Suspended';
}
