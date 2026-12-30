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
class ShortNumberMetadata_CA extends PhoneMetadata
{
    protected const ID = 'CA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-9]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|988|[29]11', '112', [3], []];
    protected const EMERGENCY = ['112|911', '112', [3], []];
    protected const SHORT_CODE = ['[1-35-9]\d{4,5}|112|[2-8]11|9(?:11|88)', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['[235-7]11', '211', [3], []];
    protected const SMS_SERVICES = ['[1-35-9]\d{4,5}', '10000', [5, 6], []];

    protected ?string $internationalPrefix = '';
}
