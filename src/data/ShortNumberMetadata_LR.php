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
class ShortNumberMetadata_LR extends PhoneMetadata
{
    protected const ID = 'LR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[3489]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['355|911', '355', [3], []];
    protected const EMERGENCY = ['355|911', '355', [3], []];
    protected const SHORT_CODE = ['355|4040|8(?:400|933)|911', '355', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['(?:404|8(?:40|93))\d', '4040', [4], []];
    protected const SMS_SERVICES = ['(?:404|8(?:40|93))\d', '4040', [4], []];

    protected ?string $internationalPrefix = '';
}
