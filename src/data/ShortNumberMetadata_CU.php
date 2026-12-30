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
class ShortNumberMetadata_CU extends PhoneMetadata
{
    protected const ID = 'CU';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12]\d\d(?:\d{3,4})?', null, [3, 6, 7], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['10[4-7]|(?:116|204\d)\d{3}', '104', [], []];
    protected const EMERGENCY = ['10[4-6]', '104', [3], []];
    protected const SHORT_CODE = ['1(?:0[4-7]|1(?:6111|8)|40)|2045252', '104', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
