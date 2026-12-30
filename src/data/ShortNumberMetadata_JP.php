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
class ShortNumberMetadata_JP extends PhoneMetadata
{
    protected const ID = 'JP';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01]\d\d(?:\d{5,7})?', null, [3, 8, 9, 10], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[089]', '110', [3], []];
    protected const EMERGENCY = ['11[09]', '110', [3], []];
    protected const SHORT_CODE = ['000[2569]\d{4,6}|1(?:0[24]|1[089]|44|89)', '102', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['000[2569]\d{4,6}', '00020000', [8, 9, 10], []];

    protected ?string $internationalPrefix = '';
}
