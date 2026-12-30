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
class ShortNumberMetadata_FM extends PhoneMetadata
{
    protected const ID = 'FM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[39]\d\d(?:\d{3})?', null, [3, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['320\d{3}|911', '911', [], []];
    protected const EMERGENCY = ['(?:32022|91)1', '911', [], []];
    protected const SHORT_CODE = ['(?:32022|91)1', '911', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
