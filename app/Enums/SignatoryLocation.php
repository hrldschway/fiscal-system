<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static LEFT()
 * @method static static MIDDLE()
 * @method static static RIGHT()
 */
final class SignatoryLocation extends Enum
{
    const LEFT   = 'Left';
    const MIDDLE = 'Middle';
    const RIGHT  = 'Right';
}
