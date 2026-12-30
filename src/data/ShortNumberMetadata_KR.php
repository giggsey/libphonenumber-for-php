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
class ShortNumberMetadata_KR extends PhoneMetadata
{
    protected const ID = 'KR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d(?:\d(?:\d(?:\d{3})?)?)?', null, [3, 4, 5, 8], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[27-9]|28|330|82)', '112', [3, 4], []];
    protected const EMERGENCY = ['11[29]', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[015]|1\d|2[01357-9]|3(?:0[01]|2|3[0-35-9]|45?|5[057]|6[569]|7[79]|8[2589]|9[0189])|41|[6-9]114)|18[28]|1811\d{4}|1[01]114',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['1(?:0[01]|1[4-6]|41|8114)|1(?:[0679]1\d|111)\d', '100', [3, 5], []];
    protected const SMS_SERVICES = ['181\d{5}', '18100000', [8], []];

    protected ?string $internationalPrefix = '';
}
