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
class ShortNumberMetadata_MW extends PhoneMetadata
{
    protected const ID = 'MW';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[189]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['199|99[7-9]', '199', [3], []];
    protected const EMERGENCY = ['199|99[7-9]', '199', [3], []];
    protected const SHORT_CODE = ['199|80400|99[7-9]', '199', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['804\d\d', '80400', [5], []];
    protected const SMS_SERVICES = ['804\d\d', '80400', [5], []];

    protected ?string $internationalPrefix = '';
}
