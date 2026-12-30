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
class ShortNumberMetadata_RU extends PhoneMetadata
{
    protected const ID = 'RU';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01]\d\d?', null, [2, 3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|(?:0|10)[1-3]', '01', [], []];
    protected const EMERGENCY = ['112|(?:0|10)[1-3]', '01', [], []];
    protected const SHORT_CODE = ['112|(?:0|10)[1-4]', '01', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
