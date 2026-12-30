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
class ShortNumberMetadata_SJ extends PhoneMetadata
{
    protected const ID = 'SJ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[023]', '110', [3], []];
    protected const EMERGENCY = ['11[023]', '110', [3], []];
    protected const SHORT_CODE = ['04\d{3}|11[023]', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['04\d{3}', '04000', [5], []];

    protected ?string $internationalPrefix = '';
}
