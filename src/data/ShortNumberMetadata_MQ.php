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
class ShortNumberMetadata_MQ extends PhoneMetadata
{
    protected const ID = 'MQ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[13]\d(?:\d(?:\d(?:\d{2})?)?)?', null, [2, 3, 4, 6], []];
    protected const PREMIUM_RATE = ['3[2469]\d\d', '3200', [4], []];
    protected const TOLL_FREE = ['1(?:12|[578])|3[01]\d\d', '15', [2, 3, 4], []];
    protected const EMERGENCY = ['1(?:12|[578])', '15', [2, 3], []];
    protected const SHORT_CODE = ['1(?:12|[578])|(?:118[02-9]|3[0-2469])\d\d', '15', [], []];
    protected const STANDARD_RATE = ['118\d{3}', '118000', [6], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
