<?php

namespace App\Enums;

use App\Models\AppropriationSource;
use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class AugmentationType extends Enum
{
    const APPROPRIATION = 'appropriation-source';
    const ALLOTMENT     = 'allotment';
}
