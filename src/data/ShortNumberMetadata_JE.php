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
class ShortNumberMetadata_JE extends PhoneMetadata
{
    protected const ID = 'JE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[129]\d\d(?:\d(?:\d{2})?)?', null, [3, 4, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|999', '112', [3], []];
    protected const EMERGENCY = ['112|999', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:00|1(?:2|8\d{3})|23|4(?:[14]|28|7\d)|5\d|7(?:0[12]|[128]|35?)|808|9[0135])|23[2-4]|999',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
