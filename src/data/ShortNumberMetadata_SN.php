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
class ShortNumberMetadata_SN extends PhoneMetadata
{
    protected const ID = 'SN';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12]\d{1,5}', null, [2, 3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['2(?:0[246]|[468])\d{3}', '24000', [5, 6], []];
    protected const TOLL_FREE = ['1(?:515|[78])|2(?:00|1)\d{3}', '17', [2, 4, 5, 6], []];
    protected const EMERGENCY = ['1[78]', '17', [2], []];
    protected const SHORT_CODE = ['1(?:1[69]|(?:[246]\d|51)\d)|2(?:0[0-246]|[12468])\d{3}|1[278]', '12', [], []];
    protected const STANDARD_RATE = ['2(?:01|2)\d{3}', '22000', [5, 6], []];
    protected const CARRIER_SPECIFIC = ['1[46]\d\d', '1400', [4], []];
    protected const SMS_SERVICES = ['2[468]\d{3}', '24000', [5], []];

    protected ?string $internationalPrefix = '';
}
