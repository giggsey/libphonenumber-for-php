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
class ShortNumberMetadata_CM extends PhoneMetadata
{
    protected const ID = 'CM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[18]\d{1,3}', null, [2, 3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[37]|[37])', '13', [2, 3], []];
    protected const EMERGENCY = ['1(?:1[37]|[37])', '13', [2, 3], []];
    protected const SHORT_CODE = ['1(?:1[37]|[37])|8711', '13', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['871\d', '8710', [4], []];
    protected const SMS_SERVICES = ['871\d', '8710', [4], []];

    protected ?string $internationalPrefix = '';
}
