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
class ShortNumberMetadata_CN extends PhoneMetadata
{
    protected const ID = 'CN';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d(?:\d(?:\d(?:\d(?:\d\d(?:\d{3,4})?)?)?)?)?', null, [3, 4, 5, 6, 8, 11, 12], []];
    protected const PREMIUM_RATE = ['106[26]\d{4}', '10620000', [8], []];
    protected const TOLL_FREE = ['1(?:1[09]|2(?:[02]|1\d\d|395))', '110', [3, 5], []];
    protected const EMERGENCY = ['1(?:1[09]|20)', '110', [3], []];

    protected const SHORT_CODE = [
        '1(?:(?:0(?:[0-2]\d|6(?:(?:[268]\d|[39](?:[0-49]|[5-8]\d{4}))\d\d|5)|8)|2[13]\d)\d|1[0249]|6[08])|9[56]\d{3,4}|1(?:0(?:0|690\d{6})|2[023])',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [
        '1(?:0(?:(?:[0-2]\d|8)\d|6[3589]\d(?:\d{3}(?:\d{3,4})?)?)|1[24]|23(?:[0-8]\d|9[0-46-9])?|6[08])|9[56]\d{3,4}|100',
        '100',
        [],
        [],
    ];

    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['1(?:06\d\d(?:\d{3}(?:\d{3,4})?)?|2110)', '10600', [5, 8, 11, 12], []];

    protected ?string $internationalPrefix = '';
}
