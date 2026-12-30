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
class ShortNumberMetadata_DZ extends PhoneMetadata
{
    protected const ID = 'DZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[17]\d{1,3}', null, [2, 3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:12|[47]|54\d)', '14', [], []];
    protected const EMERGENCY = ['1(?:12|[47])', '14', [2, 3], []];
    protected const SHORT_CODE = ['1(?:055|12|[47]|548)|730', '14', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['730', '730', [3], []];
    protected const SMS_SERVICES = ['730', '730', [3], []];

    protected ?string $internationalPrefix = '';
}
