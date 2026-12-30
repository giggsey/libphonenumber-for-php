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
class ShortNumberMetadata_IL extends PhoneMetadata
{
    protected const ID = 'IL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[0-2]|12)', '100', [3], []];
    protected const EMERGENCY = ['1(?:0[0-2]|12)', '100', [3], []];
    protected const SHORT_CODE = ['1(?:0[0-2]|1(?:[013-9]\d|2)|[2-9]\d\d)|2407|(?:104|27)00', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['104\d\d', '10400', [5], []];
    protected const SMS_SERVICES = ['104\d\d', '10400', [5], []];

    protected ?string $internationalPrefix = '';
}
