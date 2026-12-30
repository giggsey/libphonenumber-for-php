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
class ShortNumberMetadata_HU extends PhoneMetadata
{
    protected const ID = 'HU';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[457]|12|4[0-4]\d)|1(?:16\d|37|45)\d\d', '104', [], []];
    protected const EMERGENCY = ['1(?:0[457]|12)', '104', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[457]|1(?:2|6(?:000|1(?:11|23))|800)|2(?:0[0-4]|1[013489]|2[0-5]|3[0-46]|4[0-24-68]|5[0-2568]|6[06]|7[0-25-7]|8[028]|9[08])|37(?:00|37|7[07])|4(?:0[0-5]|1[013-8]|2[034]|3[23]|4[02-9]|5(?:00|41|67))|777|8(?:1[27-9]|2[04]|40|[589]))',
        '104',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['1(?:4[0-4]|77)\d|1(?:18|2|45)\d\d', '1200', [4, 5], []];
    protected const SMS_SERVICES = ['184\d', '1840', [4], []];

    protected ?string $internationalPrefix = '';
}
