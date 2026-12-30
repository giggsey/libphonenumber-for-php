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
class ShortNumberMetadata_NP extends PhoneMetadata
{
    protected const ID = 'NP';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[0-36]|12)|1(?:09|11)\d', '100', [], []];
    protected const EMERGENCY = ['1(?:0[0-3]|12)', '100', [3], []];
    protected const SHORT_CODE = ['1(?:0(?:[0-36]|98)|1(?:1[1-4]|2))', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
