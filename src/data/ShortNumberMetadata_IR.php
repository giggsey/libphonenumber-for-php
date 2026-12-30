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
class ShortNumberMetadata_IR extends PhoneMetadata
{
    protected const ID = 'IR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[129]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[0-68]|2[0-59]|9[0-579])|911', '110', [3], []];
    protected const EMERGENCY = ['1(?:1[025]|25)|911', '110', [3], []];

    protected const SHORT_CODE = [
        '1(?:1[0-68]|2[0-59]|3[346-8]|4(?:[0147]|[289]0)|5(?:0[14]|1[02479]|2[0-3]|39|[49]0|65)|6(?:[16]6|[27]|90)|8(?:03|1[18]|22|3[37]|4[28]|88|99)|9[0-579])|20(?:[09]0|1(?:[038]|1[079]|26|9[69])|2[01])|9(?:11|9(?:0009|90))',
        '110',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['1(?:5[0-469]|8[0-489])\d', '1500', [4], []];
    protected const CARRIER_SPECIFIC = ['(?:1(?:5[0-469]|8[0-489])|99(?:0\d\d|9))\d', '1500', [4, 6], []];
    protected const SMS_SERVICES = ['990\d{3}', '990000', [6], []];

    protected ?string $internationalPrefix = '';
}
