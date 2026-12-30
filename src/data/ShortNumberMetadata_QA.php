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
class ShortNumberMetadata_QA extends PhoneMetadata
{
    protected const ID = 'QA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[129]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = ['900', '900', [3], []];
    protected const TOLL_FREE = ['99\d', '990', [3], []];
    protected const EMERGENCY = ['999', '999', [3], []];
    protected const SHORT_CODE = ['9(?:00|[19]\d)|(?:1|20|9[27]\d)\d\d', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
