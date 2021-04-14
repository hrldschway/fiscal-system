<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static CARD_SUSPENDED()
 * @method static static CARD_IN_PROGRESS()
 */
final class SmsNotificationType extends Enum
{
    const CARD_IS_CREATED =   'Card is created';
    const CARD_SUSPENDED =   'Card Suspended';
    const CARD_IN_PROGRESS =   'Card In-Progress';
    const CARD_IN_ACCOUNTING =   'Card in accounting';
    const CARD_IN_TREASURY =   'Card in treasury';
    const CARD_IN_MAYORS_OFFICE =   'Card in mayors office';
    const CARD_IS_RELEASED =   'Card is released';
}
