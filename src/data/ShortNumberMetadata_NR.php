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
class ShortNumberMetadata_NR extends PhoneMetadata
{
    protected const ID = 'NR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[0-2]', '110', [], []];
    protected const EMERGENCY = ['11[0-2]', '110', [], []];
    protected const SHORT_CODE = ['1(?:1[0-2]|23|92)', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
