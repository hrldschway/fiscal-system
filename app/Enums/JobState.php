<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static PART_TIME()
 * @method static static CONTRACTUAL()
 * @method static static FULLTIME()
 */
final class JobState extends Enum
{
    const PART_TIME = 'Part Time';
    const CONTRACTUAL = 'Contractual';
    const FULLTIME = 'Fulltime';
}
