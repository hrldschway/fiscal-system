<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static MALE()
 * @method static static FEMALE()
 * @method static static OTHER()
 */
final class Gender extends Enum
{
    const MALE = 'Male';
    const FEMALE = 'Female';
    const OTHER = 'Other';
}
