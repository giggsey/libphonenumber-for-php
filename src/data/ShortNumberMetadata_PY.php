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
class ShortNumberMetadata_PY extends PhoneMetadata
{
    protected const ID = 'PY';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12459]\d\d(?:\d{3,4})?', null, [3, 6, 7], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['128|911', '128', [3], []];
    protected const EMERGENCY = ['128|911', '128', [3], []];
    protected const SHORT_CODE = ['[1245][01]\d{5}|(?:1[1-9]|[245]0\d{3})\d|911', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['[1245][01]\d{5}|[245]0\d{4}', '200000', [6, 7], []];
    protected const SMS_SERVICES = ['[1245][01]\d{5}|[245]0\d{4}', '200000', [6, 7], []];

    protected ?string $internationalPrefix = '';
}
