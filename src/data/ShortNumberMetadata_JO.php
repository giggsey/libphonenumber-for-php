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
class ShortNumberMetadata_JO extends PhoneMetadata
{
    protected const ID = 'JO';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = ['9[0-4689]\d{3}', '90000', [5], []];
    protected const TOLL_FREE = ['1(?:0[235]|1[2-6]|9[127])|911', '102', [3], []];
    protected const EMERGENCY = ['1(?:12|9[127])|911', '112', [3], []];
    protected const SHORT_CODE = ['1(?:0[2359]|1[0-68]|9[0-24-79])|9[0-4689]\d{3}|911', '102', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['9[0-4689]\d{3}', '90000', [5], []];
    protected const SMS_SERVICES = ['9[0-4689]\d{3}', '90000', [5], []];

    protected ?string $internationalPrefix = '';
}
