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
class ShortNumberMetadata_AR extends PhoneMetadata
{
    protected const ID = 'AR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01389]\d{1,4}', null, [2, 3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['000|1(?:0[0-35-7]|1[0245]|2[015]|3[47]|4[478]|9)|911', '19', [2, 3], []];
    protected const EMERGENCY = ['10[017]|911', '100', [3], []];
    protected const SHORT_CODE = ['000|1(?:0[0-35-7]|1[02-5]|2[015]|3[47]|4[478]|9)|3372|89338|911', '19', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['893\d\d', '89300', [5], []];
    protected const SMS_SERVICES = ['(?:337|893\d)\d', '3370', [4, 5], []];

    protected ?string $internationalPrefix = '';
}
