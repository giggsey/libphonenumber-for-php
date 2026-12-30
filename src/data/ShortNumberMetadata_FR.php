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
class ShortNumberMetadata_FR extends PhoneMetadata
{
    protected const ID = 'FR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-8]\d{1,5}', null, [2, 3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['(?:1(?:0|18\d)|366|[4-8]\d\d)\d\d|3[2-9]\d\d', '1000', [4, 5, 6], []];
    protected const TOLL_FREE = ['1(?:1[02459]|[578]|9[167])|224|(?:3370|74)0|(?:116\d|3[01])\d\d', '15', [], []];
    protected const EMERGENCY = ['1(?:12|[578])', '15', [2, 3], []];

    protected const SHORT_CODE = [
        '1(?:0\d\d|1(?:[02459]|6(?:00[06]|11[17])|8\d{3})|[578]|9[167])|2(?:0(?:00|2)0|24)|[3-8]\d{4}|3\d{3}|6(?:1[14]|34)|7(?:0[06]|22|40)',
        '15',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['202\d|6(?:1[14]|34)|70[06]', '611', [3, 4], []];
    protected const CARRIER_SPECIFIC = ['118777|224|6(?:1[14]|34)|7(?:0[06]|22|40)|20(?:0\d|2)\d', '224', [3, 4, 5, 6], []];
    protected const SMS_SERVICES = ['114|[3-8]\d{4}', '114', [3, 5], []];

    protected ?string $internationalPrefix = '';
}
