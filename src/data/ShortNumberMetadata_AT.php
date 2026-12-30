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
class ShortNumberMetadata_AT extends PhoneMetadata
{
    protected const ID = 'AT';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1268]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:12|2[0238]|3[03]|4[0-247])|1(?:16\d\d|4[58])\d', '112', [3, 4, 6], []];
    protected const EMERGENCY = ['1(?:[12]2|33|44)', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:2|6(?:00[06]|1(?:17|23)))|2[0238]|3[03]|4(?:[0-247]|5[05]|84))|(?:2(?:066|20)|61|8108[1-3])0',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['220\d|610|(?:206|810\d)\d\d', '610', [], []];
    protected const SMS_SERVICES = ['206\d\d', '20600', [5], []];

    protected ?string $internationalPrefix = '';
}
