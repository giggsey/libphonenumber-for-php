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
class ShortNumberMetadata_MY extends PhoneMetadata
{
    protected const ID = 'MY';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1369]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['112|999', '112', [3], []];
    protected const EMERGENCY = ['112|999', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:0[01348]|1(?:[02]|1[128]|311)|2(?:0[125]|[13-6]|2\d{0,2})|(?:3[1-35-79]|7[45])\d\d?|5(?:454|5\d\d?|77|888|999?)|8(?:18?|2|8[18])|9(?:[124]\d?|68|71|9[0679]))|66628|99[1-469]|13[5-7]|(?:1(?:0[569]|309|5[12]|7[136-9]|9[03])|3[23679]\d\d)\d',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['666\d\d', '66600', [5], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['(?:3[23679]\d|666)\d\d', '32000', [5], []];

    protected ?string $internationalPrefix = '';
}
