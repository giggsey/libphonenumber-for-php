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
class ShortNumberMetadata_UY extends PhoneMetadata
{
    protected const ID = 'UY';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['128|911', '128', [3], []];
    protected const EMERGENCY = ['128|911', '128', [3], []];
    protected const SHORT_CODE = ['1(?:0[4-9]|1[2368]|2[0-3568]|787|997\d?)|911', '104', [], []];
    protected const STANDARD_RATE = ['178\d', '1780', [4], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
