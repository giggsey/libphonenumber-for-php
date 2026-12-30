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
class ShortNumberMetadata_IQ extends PhoneMetadata
{
    protected const ID = 'IQ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1479]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[04]|15|22)', '100', [3], []];
    protected const EMERGENCY = ['1(?:0[04]|15|22)', '100', [3], []];
    protected const SHORT_CODE = ['1(?:0[04]|15|22)|4432|71117|9988', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['(?:443|711\d|998)\d', '4430', [4, 5], []];
    protected const SMS_SERVICES = ['(?:443|711\d|998)\d', '4430', [4, 5], []];

    protected ?string $internationalPrefix = '';
}
