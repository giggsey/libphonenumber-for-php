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
class ShortNumberMetadata_UA extends PhoneMetadata
{
    protected const ID = 'UA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[189]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[1-3]|1(?:2|6\d{3}))', '101', [3, 6], []];
    protected const EMERGENCY = ['1(?:0[1-3]|12)', '101', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[1-49]|1(?:2|6(?:000|1(?:11|23))|8\d\d?)|(?:[278]|5\d)\d)|[89]00\d\d?|151|1(?:06|4\d|6)\d\d',
        '101',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['(?:118|[89]00)\d\d?', '1180', [4, 5], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
