<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class ShortNumberMetadata_AL extends PhoneMetadata
{
    protected const ID = 'AL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[15]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['5\d{4}', '50000', [5], []];
    protected const TOLL_FREE = ['1(?:1(?:2|6[01]\d\d)|2[7-9]|3[15]|41)', '112', [3, 6], []];
    protected const EMERGENCY = ['1(?:12|2[7-9])', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:6(?:000|1(?:06|11|23))|8\d\d)|65\d|89[12])|5\d{4}|1(?:[1349]\d|2[2-9])',
        '110',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['123', '123', [3], []];
    protected const SMS_SERVICES = ['131|5\d{4}', '131', [3, 5], []];

    protected ?string $internationalPrefix = '';
}
