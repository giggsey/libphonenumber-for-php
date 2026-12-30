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
class ShortNumberMetadata_EG extends PhoneMetadata
{
    protected const ID = 'EG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[13]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:2[23]|80)', '122', [3], []];
    protected const EMERGENCY = ['1(?:2[23]|80)', '122', [3], []];
    protected const SHORT_CODE = ['1(?:2[23]|[679]\d{3}|80)|34400', '122', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['344\d\d', '34400', [5], []];
    protected const SMS_SERVICES = ['344\d\d', '34400', [5], []];

    protected ?string $internationalPrefix = '';
}
