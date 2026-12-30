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
class ShortNumberMetadata_AU extends PhoneMetadata
{
    protected const ID = 'AU';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[0-27]\d{2,7}', null, [3, 4, 5, 6, 7, 8], []];
    protected const PREMIUM_RATE = ['1(?:2(?:34|456)|9\d{4,6})', '1234', [4, 5, 6, 7, 8], []];
    protected const TOLL_FREE = ['000|1(?:06|12|258885|55\d)|733', '000', [3, 4, 7], []];
    protected const EMERGENCY = ['000|1(?:06|12)', '000', [3], []];

    protected const SHORT_CODE = [
        '000|1(?:06|1(?:00|2|9[46])|2(?:014[1-3]|[23]\d|(?:4|5\d)\d{2,3}|68[689]|72(?:20|3\d\d)|8(?:[013-9]\d|2))|555|9\d{4,6})|225|7(?:33|67)',
        '000',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['1(?:1[09]\d|24733)|225|767', '225', [3, 4, 6], []];
    protected const CARRIER_SPECIFIC = ['1(?:258885|55\d)', '1550', [4, 7], []];
    protected const SMS_SERVICES = ['19\d{4,6}', '190000', [6, 7, 8], []];

    protected ?string $internationalPrefix = '';
}
