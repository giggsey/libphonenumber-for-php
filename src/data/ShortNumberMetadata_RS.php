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
class ShortNumberMetadata_RS extends PhoneMetadata
{
    protected const ID = 'RS';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d{1,5}', null, [2, 3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|9[2-4]', '92', [2, 3], []];
    protected const EMERGENCY = ['112|9[2-4]', '92', [2, 3], []];
    protected const SHORT_CODE = ['1[189]\d{1,4}|9[2-4]', '92', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
