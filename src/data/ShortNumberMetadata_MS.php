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
class ShortNumberMetadata_MS extends PhoneMetadata
{
    protected const ID = 'MS';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[29]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:11|88|99)', '911', [], []];
    protected const EMERGENCY = ['9(?:11|99)', '911', [], []];
    protected const SHORT_CODE = ['211|9(?:11|88|99)', '211', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
