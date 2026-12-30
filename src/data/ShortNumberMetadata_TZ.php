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
class ShortNumberMetadata_TZ extends PhoneMetadata
{
    protected const ID = 'TZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[149]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[0-79]|9[09])|999', '110', [3], []];
    protected const EMERGENCY = ['11[0-245]|999', '110', [3], []];
    protected const SHORT_CODE = ['1(?:1\d|9[09])|46400|999', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['464\d\d', '46400', [5], []];
    protected const SMS_SERVICES = ['464\d\d', '46400', [5], []];

    protected ?string $internationalPrefix = '';
}
