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
class ShortNumberMetadata_IM extends PhoneMetadata
{
    protected const ID = 'IM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[189]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['999', '999', [3], []];
    protected const EMERGENCY = ['999', '999', [3], []];
    protected const SHORT_CODE = ['1\d\d(?:\d{3})?|8(?:6444|9887)|999', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['8(?:64|98)\d\d', '86400', [5], []];

    protected ?string $internationalPrefix = '';
}
