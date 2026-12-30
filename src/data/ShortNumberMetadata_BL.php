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
class ShortNumberMetadata_BL extends PhoneMetadata
{
    protected const ID = 'BL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[13]\d(?:\d\d(?:\d{2})?)?', null, [2, 4, 6], []];
    protected const PREMIUM_RATE = ['3[2469]\d\d', '3200', [4], []];
    protected const TOLL_FREE = ['18|3(?:00|1[0-689])\d', '18', [2, 4], []];
    protected const EMERGENCY = ['18', '18', [2], []];
    protected const SHORT_CODE = ['18|3(?:00[0-79]|1[0-689]\d)|(?:118[02-9]|3[2469])\d\d', '18', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
