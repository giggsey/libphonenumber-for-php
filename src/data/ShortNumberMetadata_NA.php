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
class ShortNumberMetadata_NA extends PhoneMetadata
{
    protected const ID = 'NA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['10111', '10111', [5], []];
    protected const EMERGENCY = ['10111', '10111', [5], []];
    protected const SHORT_CODE = ['(?:10|93)111|(?:1\d|9)\d\d', '900', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
