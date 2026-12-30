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
class ShortNumberMetadata_SL extends PhoneMetadata
{
    protected const ID = 'SL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[069]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['(?:01|99)9', '019', [3], []];
    protected const EMERGENCY = ['(?:01|99)9', '019', [3], []];
    protected const SHORT_CODE = ['(?:01|99)9|60400', '019', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['604\d\d', '60400', [5], []];
    protected const SMS_SERVICES = ['604\d\d', '60400', [5], []];

    protected ?string $internationalPrefix = '';
}
