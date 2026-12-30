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
class ShortNumberMetadata_GA extends PhoneMetadata
{
    protected const ID = 'GA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d(?:\d{2})?', null, [2, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['18|1(?:3\d|73)\d', '18', [], []];
    protected const EMERGENCY = ['1(?:3\d\d|730|8)', '18', [], []];
    protected const SHORT_CODE = ['1(?:3\d\d|730|8)', '18', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
