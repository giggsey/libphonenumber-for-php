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
class ShortNumberMetadata_NE extends PhoneMetadata
{
    protected const ID = 'NE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-3578]\d(?:\d(?:\d{3})?)?', null, [2, 3, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:18|[578])|723\d{3}', '15', [], []];
    protected const EMERGENCY = ['1(?:18|[578])|723141', '15', [], []];
    protected const SHORT_CODE = ['1(?:0[01]|1[128]|2[034]|3[013]|[46]0|55?|[78])|222|333|555|723141|888', '15', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['1(?:0[01]|1[12]|2[034]|3[013]|[46]0|55)|222|333|555|888', '100', [3], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
