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
class ShortNumberMetadata_HK extends PhoneMetadata
{
    protected const ID = 'HK';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d{2,6}', null, [3, 4, 5, 6, 7], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|99[29]', '112', [3], []];
    protected const EMERGENCY = ['112|99[29]', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0(?:(?:[0136]\d|2[14])\d{0,3}|8[138])|12|2(?:[0-3]\d{0,4}|(?:58|8[13])\d{0,3})|7(?:[135-9]\d{0,4}|219\d{0,2})|8(?:0(?:(?:[13]|60\d)\d|8)|1(?:0\d|[2-8])|2(?:0[5-9]|(?:18|2)2|3|8[128])|(?:(?:3[0-689]\d|7(?:2[1-389]|8[0235-9]|93))\d|8)\d|50[138]|6(?:1(?:11|86)|8)))|99[29]|10[0139]',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['109|1(?:08|85\d)\d', '109', [3, 4, 5], []];
    protected const SMS_SERVICES = ['992', '992', [3], []];

    protected ?string $internationalPrefix = '';
}
