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
class ShortNumberMetadata_NL extends PhoneMetadata
{
    protected const ID = 'NL';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1349]\d\d(?:\d(?:\d{2})?)?', null, [3, 4, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:2|6\d{3})|911', '112', [3, 6], []];
    protected const EMERGENCY = ['112|911', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:2|6(?:00[06]|1(?:11|23)))|2(?:0[0-4]|3[34]|44)|3[03-9]\d|400|8(?:[02-9]\d|1[0-79]))|[34]000|911',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['120\d', '1200', [4], []];
    protected const SMS_SERVICES = ['[34]00\d', '3000', [4], []];

    protected ?string $internationalPrefix = '';
}
