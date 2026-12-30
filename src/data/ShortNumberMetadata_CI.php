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
class ShortNumberMetadata_CI extends PhoneMetadata
{
    protected const ID = 'CI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[01]|[78]0)', '110', [3], []];
    protected const EMERGENCY = ['1(?:1[01]|[78]0)', '110', [3], []];
    protected const SHORT_CODE = ['1(?:1[01]|[78]0)|4443', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['444\d', '4440', [4], []];
    protected const SMS_SERVICES = ['444\d', '4440', [4], []];

    protected ?string $internationalPrefix = '';
}
