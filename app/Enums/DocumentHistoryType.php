<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static SAAOB()
 * @method static static SCBAA()
 * @method static static SAAOB_LUMP_SUM()
 * @method static static AUGMENTATION()
 * @method static static APPROPRIATION_SOURCE()
 * @method static static APPROPRIATION_ADJUSTMENT()
 * @method static static TRANSACTION()
 * @method static static ACCOUNTING()
 * @method static static OBLIGATION()
 */
final class DocumentHistoryType extends Enum
{
    const SAAOB = 'SAAOB';
    const SCBAA = 'SCBAA';
    const SAAOB_LUMP_SUM = 'SAAOB Lump Sum';
    const ALLOTMENT_RELEASE = 'Summary of Allotment Release';
    const AUGMENTATION = 'Augmentation Report';
    const APPROPRIATION_SOURCE = 'Appropriation Source Report';
    const APPROPRIATION_ADJUSTMENT = 'Appropriation Adjustment Report';
    const TRANSACTION = 'Summary of Transactions';
    const ACCOUNTING = 'Accounting Report';
    const OBLIGATION = 'Obligation';
}
