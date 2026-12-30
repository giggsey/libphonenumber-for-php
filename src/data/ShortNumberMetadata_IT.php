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
class ShortNumberMetadata_IT extends PhoneMetadata
{
    protected const ID = 'IT';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d{2,6}', null, [3, 4, 5, 6, 7], []];
    protected const PREMIUM_RATE = ['(?:12|4(?:[478](?:[0-4]|[5-9]\d\d)|55))\d\d', '1200', [4, 5, 7], []];
    protected const TOLL_FREE = ['1(?:1(?:[2358]|6\d{3})|46|87)', '112', [3, 6], []];
    protected const EMERGENCY = ['11[2358]', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0\d{2,3}|1(?:[2-57-9]|6(?:000|111))|3[39]|4(?:82|9\d{1,3})|5(?:00|1[58]|2[25]|3[03]|44|[59])|60|8[67]|9(?:[01]|2[2-9]|4\d|696))|4(?:2323|5045)|14\d|(?:1(?:2|92[01])|4(?:3(?:[01]|[45]\d\d)|[478](?:[0-4]|[5-9]\d\d)|55))\d\d',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['4(?:3(?:[01]|[45]\d\d)|[478](?:[0-4]|[5-9]\d\d)|5[05])\d\d', '43000', [5, 7], []];

    protected ?string $internationalPrefix = '';
}
