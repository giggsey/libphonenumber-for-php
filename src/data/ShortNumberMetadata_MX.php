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
class ShortNumberMetadata_MX extends PhoneMetadata
{
    protected const ID = 'MX';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[0579]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = ['(?:530\d|776)\d', '7760', [4, 5], []];
    protected const TOLL_FREE = ['0(?:6[0568]|80)|911', '060', [3], []];
    protected const EMERGENCY = ['0(?:6[0568]|80)|911', '060', [3], []];
    protected const SHORT_CODE = ['0[1-9]\d|53053|7766|911', '010', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['0(?:[249]0|[35][01])', '020', [3], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
