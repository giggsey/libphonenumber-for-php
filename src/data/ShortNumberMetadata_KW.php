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
class ShortNumberMetadata_KW extends PhoneMetadata
{
    protected const ID = 'KW';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[18]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112', '112', [3], []];
    protected const EMERGENCY = ['112', '112', [3], []];
    protected const SHORT_CODE = ['1[0-7]\d|89887', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['898\d\d', '89800', [5], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
