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
class ShortNumberMetadata_SE extends PhoneMetadata
{
    protected const ID = 'SE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-37-9]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = ['11811[89]|72\d{3}', '72000', [5, 6], []];
    protected const TOLL_FREE = ['11(?:2|(?:3|6\d)\d\d|414|77)|900\d\d', '112', [], []];
    protected const EMERGENCY = ['112|90000', '112', [3, 5], []];

    protected const SHORT_CODE = [
        '11(?:[25]|313|6(?:00[06]|1(?:1[17]|23))|7[0-8])|2(?:2[02358]|33|4[01]|50|6[1-4])|32[13]|8(?:22|88)|9(?:0(?:00|51)0|12)|(?:11(?:4|8[02-46-9])|7\d\d|90[2-4])\d\d|(?:118|90)1(?:[02-9]\d|1[013-9])',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['2(?:2[02358]|33|4[01]|50|6[1-4])|32[13]|8(?:22|88)|912', '220', [3], []];
    protected const SMS_SERVICES = ['7\d{4}', '70000', [5], []];

    protected ?string $internationalPrefix = '';
}
