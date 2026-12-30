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
class ShortNumberMetadata_CH extends PhoneMetadata
{
    protected const ID = 'CH';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-9]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['1(?:14|8[0-2589])\d|543|83111', '543', [3, 4, 5], []];
    protected const TOLL_FREE = ['1(?:1(?:[278]|6\d{3})|4[247])|5200', '112', [3, 4, 6], []];
    protected const EMERGENCY = ['1(?:1[278]|44)', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[78]\d\d|1(?:[278]|45|6(?:000|111))|4(?:[02-57]|1[0145])|6(?:00|[1-46])|8(?:02|1[189]|[25]0|7|8[08]|99))|[2-9]\d{2,4}',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['1(?:4[035]|6[1-46])|1(?:41|60)\d', '140', [3, 4], []];
    protected const CARRIER_SPECIFIC = ['5(?:200|35)', '535', [3, 4], []];
    protected const SMS_SERVICES = ['[2-9]\d{2,4}', '200', [3, 4, 5], []];

    protected ?string $internationalPrefix = '';
}
