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
class ShortNumberMetadata_MU extends PhoneMetadata
{
    protected const ID = 'MU';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[189]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[45]|99[59]', '114', [3], []];
    protected const EMERGENCY = ['11[45]|99[59]', '114', [3], []];
    protected const SHORT_CODE = ['1\d{2,4}|(?:8\d\d|99)\d', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
