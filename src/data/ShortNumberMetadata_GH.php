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
class ShortNumberMetadata_GH extends PhoneMetadata
{
    protected const ID = 'GH';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14589]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['19[1-3]|999', '191', [3], []];
    protected const EMERGENCY = ['19[1-3]|999', '191', [3], []];
    protected const SHORT_CODE = ['19[1-3]|40404|(?:54|83)00|999', '191', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['404\d\d|(?:54|83)0\d', '5400', [4, 5], []];
    protected const SMS_SERVICES = ['404\d\d|(?:54|83)0\d', '5400', [4, 5], []];

    protected ?string $internationalPrefix = '';
}
