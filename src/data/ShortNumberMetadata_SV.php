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
class ShortNumberMetadata_SV extends PhoneMetadata
{
    protected const ID = 'SV';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[149]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['116\d{3}|911', '911', [3, 6], []];
    protected const EMERGENCY = ['91[13]', '911', [3], []];
    protected const SHORT_CODE = ['1(?:1(?:2|6111)|2[136-8]|3[0-6]|9[05])|40404|9(?:1\d|29)', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['404\d\d', '40400', [5], []];
    protected const SMS_SERVICES = ['404\d\d', '40400', [5], []];

    protected ?string $internationalPrefix = '';
}
