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
class ShortNumberMetadata_PL extends PhoneMetadata
{
    protected const ID = 'PL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:2|6\d{3})|99[7-9]', '112', [3, 6], []];
    protected const EMERGENCY = ['112|99[7-9]', '112', [3], []];
    protected const SHORT_CODE = ['1(?:1(?:2|61(?:11|23)|891[23])|9\d{3})|9(?:8[4-7]|9[1-9])|11[68]000', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
