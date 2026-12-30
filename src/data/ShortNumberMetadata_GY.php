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
class ShortNumberMetadata_GY extends PhoneMetadata
{
    protected const ID = 'GY';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[019]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['91[1-4]', '911', [3], []];
    protected const EMERGENCY = ['91[1-3]', '911', [3], []];

    protected const SHORT_CODE = [
        '0(?:02|(?:17|80)1|444|7(?:[67]7|9)|9(?:0[78]|[2-47]))|1(?:443|5[568])|91[1-4]',
        '002',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['144\d', '1440', [4], []];
    protected const SMS_SERVICES = ['144\d', '1440', [4], []];

    protected ?string $internationalPrefix = '';
}
