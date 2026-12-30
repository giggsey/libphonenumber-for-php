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
class ShortNumberMetadata_RO extends PhoneMetadata
{
    protected const ID = 'RO';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[18]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['(?:1(?:18[39]|[24])|8[48])\d\d', '1200', [4, 6], []];
    protected const TOLL_FREE = ['11(?:[23]|6\d{3})', '112', [3, 6], []];
    protected const EMERGENCY = ['112', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:[23]|6(?:000|1(?:11|23))|8(?:(?:01|8[18])1|119|[23]00|932))|[24]\d\d|9(?:0(?:00|19)|1[19]|21|3[02]|5[178]))|8[48]\d\d',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['113|(?:1[24]|8[48])\d\d', '113', [3, 4], []];

    protected ?string $internationalPrefix = '';
}
