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
class ShortNumberMetadata_BE extends PhoneMetadata
{
    protected const ID = 'BE';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-9]\d\d(?:\d(?:\d{2})?)?', null, [3, 4, 6], []];
    protected const PREMIUM_RATE = ['1(?:2[03]|40)4|(?:1(?:[24]1|3[01])|[2-79]\d\d)\d', '1204', [4], []];
    protected const TOLL_FREE = ['1(?:0[0-35-8]|1[0269]|7(?:12|77)|813)|(?:116|8)\d{3}', '100', [], []];
    protected const EMERGENCY = ['1(?:0[01]|12)', '100', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[0-8]|16117|2(?:12|3[0-24])|313|414|5(?:1[05]|5[15]|66|95)|6(?:1[167]|36|6[16])|7(?:[07][017]|1[27-9]|22|33|65)|81[39])|[2-9]\d{3}|11[02679]|1(?:1600|45)0|1(?:[2-4]9|78)9|1[2-4]0[47]',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['[2-9]\d{3}', '2000', [4], []];

    protected ?string $internationalPrefix = '';
}
