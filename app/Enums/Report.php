<?php

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ACCOUNTING_REPORT()
 * @method static static ALLOTMENT_RELEASE_REPORT()
 * @method static static ALLOTMENT_RELEASE_ORDER_REPORT()
 * @method static static APPROPRIATION_ADJUSTMENT_REPORT()
 * @method static static APPROPRIATION_SOURCE_REPORT()
 * @method static static AUGMENTATION_REPORT()
 * @method static static SAAOB_LUMP_SUM_REPORT()
 * @method static static SAAOB_REPORT()
 * @method static static SUMMARY_OF_TRANSACTIONS_REPORT()
 */
final class Report extends Enum
{
    const ACCOUNTING_REPORT                 = 'Accounting Report';
    const ALLOTMENT_RELEASE_REPORT          = 'Allotment Release Report';
    const ALLOTMENT_RELEASE_ORDER_REPORT    = 'Allotment Release Order Report';
    const APPROPRIATION_ADJUSTMENT_REPORT   = 'Appropriation Adjustment Report';
    const APPROPRIATION_SOURCE_REPORT       = 'Appropriation Source Report';
    const AUGMENTATION_REPORT               = 'Augmentation Report';
    const SAAOB_LUMP_SUM_REPORT             = 'SAAOB Lump Sum Report';
    const SAAOB_REPORT                      = 'SAAOB Report';
    const SUMMARY_OF_TRANSACTIONS_REPORT    = 'Summary of Transactions Report';
}
