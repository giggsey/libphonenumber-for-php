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
class ShortNumberMetadata_CO extends PhoneMetadata
{
    protected const ID = 'CO';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-589]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1[29]|23|32|56)', '112', [3], []];
    protected const EMERGENCY = ['1(?:1[29]|23|32|56)', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:06|1[2-9]|2[35-7]|3[27]|4[467]|5[36]|6[4-7]|95)|(?:29002|39003)9|40404|5930\d\d|89\d{4}|[23589][57]\d{3}',
        '106',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['404\d\d|8(?:[57]|9\d)\d{3}', '40400', [5, 6], []];
    protected const SMS_SERVICES = ['404\d\d|8(?:[57]|9\d)\d{3}', '40400', [5, 6], []];

    protected ?string $internationalPrefix = '';
}
