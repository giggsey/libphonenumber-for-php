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
class ShortNumberMetadata_ML extends PhoneMetadata
{
    protected const ID = 'ML';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[136-8]\d{1,4}', null, [2, 3, 4, 5], []];
    protected const PREMIUM_RATE = ['(?:12|800)2\d|3(?:52(?:11|2[02]|3[04-6]|99)|7574)', '1220', [4, 5], []];
    protected const TOLL_FREE = ['1[578]|(?:352|67)00|7402|(?:677|744|8000)\d', '15', [2, 4, 5], []];
    protected const EMERGENCY = ['1[578]', '15', [2], []];

    protected const SHORT_CODE = [
        '1(?:1(?:[013-9]\d|2)|2(?:1[02-469]|2[13])|[578])|350(?:35|57)|67(?:0[09]|[59]9|77|8[89])|74(?:0[02]|44|55)|800[0-2][12]|3(?:52|[67]\d)\d\d',
        '15',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['37(?:433|575)|7400|8001\d', '7400', [4, 5], []];
    protected const CARRIER_SPECIFIC = ['3503\d|(?:3[67]\d|800)\d\d', '35030', [5], []];
    protected const SMS_SERVICES = ['374(?:0[24-9]|[1-9]\d)|7400|3(?:6\d|75)\d\d', '7400', [4, 5], []];

    protected ?string $internationalPrefix = '';
}
