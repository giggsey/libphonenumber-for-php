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
class ShortNumberMetadata_BR extends PhoneMetadata
{
    protected const ID = 'BR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-69]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:00|12|28|8[015]|9[0-47-9])|4(?:57|82\d)|911', '100', [3, 4], []];
    protected const EMERGENCY = ['1(?:12|28|9[023])|911', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0(?:[02]|3(?:1[2-579]|2[13-9]|3[124-9]|4[1-3578]|5[1-468]|6[139]|8[149]|9[168])|5[0-35-9]|6(?:0|1[0-35-8]?|2[0145]|3[0137]?|4[37-9]?|5[0-35]|6[016]?|7[137]?|8[5-8]|9[1359]))|1[25-8]|2[357-9]|3[024-68]|4[12568]|5\d|6[0-8]|8[015]|9[0-47-9])|2(?:7(?:330|878)|85959?)|(?:32|91)1|4(?:0404?|57|828)|55555|6(?:0\d{4}|10000)|(?:133|411)[12]',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['102|273\d\d|321', '102', [3, 5], []];
    protected const CARRIER_SPECIFIC = ['151|(?:278|555)\d\d|4(?:04\d\d?|11\d|57)', '151', [3, 4, 5], []];
    protected const SMS_SERVICES = ['285\d{2,3}|321|40404|(?:27[38]\d|482)\d|6(?:0\d|10)\d{3}', '321', [], []];

    protected ?string $internationalPrefix = '';
}
