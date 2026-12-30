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
class ShortNumberMetadata_ZA extends PhoneMetadata
{
    protected const ID = 'ZA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[134]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = ['41(?:348|851)', '41348', [5], []];
    protected const TOLL_FREE = ['1(?:01\d\d|12)', '112', [3, 5], []];
    protected const EMERGENCY = ['1(?:01(?:11|77)|12)', '112', [3, 5], []];

    protected const SHORT_CODE = [
        '1(?:0(?:1(?:11|77)|20|7)|1[12]|77(?:3[237]|[45]7|6[279]|9[26]))|[34]\d{4}',
        '107',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['3(?:078[23]|7(?:064|567)|8126)|4(?:394[16]|7751|8837)|4[23]699', '30782', [5], []];
    protected const CARRIER_SPECIFIC = ['111', '111', [3], []];
    protected const SMS_SERVICES = ['[34]\d{4}', '30000', [5], []];

    protected ?string $internationalPrefix = '';
}
