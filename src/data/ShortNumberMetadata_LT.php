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
class ShortNumberMetadata_LT extends PhoneMetadata
{
    protected const ID = 'LT';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01]\d(?:\d(?:\d{3})?)?', null, [2, 3, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['0(?:11?|22?|33?)|1(?:0[1-3]|1(?:2|6111))|116(?:0\d|12)\d', '01', [], []];
    protected const EMERGENCY = ['0(?:11?|22?|33?)|1(?:0[1-3]|12)', '01', [2, 3], []];
    protected const SHORT_CODE = ['0(?:11?|22?|33?)|1(?:0[1-3]|1(?:[27-9]|6(?:000|1(?:1[17]|23))))', '01', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
