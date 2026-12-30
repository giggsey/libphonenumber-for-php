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
class ShortNumberMetadata_HR extends PhoneMetadata
{
    protected const ID = 'HR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[016-9]\d{1,5}', null, [2, 3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['06\d|(?:118|[6-8]\d{3})\d\d', '060', [3, 5, 6], []];
    protected const TOLL_FREE = ['1(?:12|9[2-4])|9[34]|1(?:16\d|39)\d\d', '93', [2, 3, 5, 6], []];
    protected const EMERGENCY = ['1(?:12|9[2-4])|9[34]', '93', [2, 3], []];

    protected const SHORT_CODE = [
        '(?:06|[6-8]\d{4})\d|1(?:1(?:2|6(?:00[06]|1(?:1[17]|23))|8\d\d)|3977|9(?:[2-5]|87))|9[34]',
        '93',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['139\d\d', '13900', [5], []];
    protected const SMS_SERVICES = ['139\d\d', '13900', [5], []];

    protected ?string $internationalPrefix = '';
}
