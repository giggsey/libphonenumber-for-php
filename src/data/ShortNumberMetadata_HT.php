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
class ShortNumberMetadata_HT extends PhoneMetadata
{
    protected const ID = 'HT';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[48]', '114', [3], []];
    protected const EMERGENCY = ['11[48]', '114', [3], []];
    protected const SHORT_CODE = ['11[48]|40404', '114', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['404\d\d', '40400', [5], []];
    protected const SMS_SERVICES = ['404\d\d', '40400', [5], []];

    protected ?string $internationalPrefix = '';
}
