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
class ShortNumberMetadata_GI extends PhoneMetadata
{
    protected const ID = 'GI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[158]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['8[1-69]\d\d', '8100', [4], []];
    protected const TOLL_FREE = ['1(?:00|1[25]|23|4(?:1|7\d)|5[15]|9[02-49])|555|(?:116\d|80)\d\d', '100', [3, 4, 6], []];
    protected const EMERGENCY = ['1(?:12|9[09])', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:00|1(?:[25]|6(?:00[06]|1(?:1[17]|23))|8\d\d)|23|4(?:1|7[014])|5[015]|9[02-49])|555|8[0-79]\d\d|8(?:00|4[0-2]|8[0-589])',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['150|87\d\d', '150', [3, 4], []];
    protected const CARRIER_SPECIFIC = ['1(?:00|1(?:5|8\d\d)|23|51|9[2-4])|555|8(?:00|4[0-2]|8[0-589])', '100', [3, 5], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
