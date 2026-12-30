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
class ShortNumberMetadata_SA extends PhoneMetadata
{
    protected const ID = 'SA';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:2|6\d{3})|9(?:11|37|9[7-9])', '112', [3, 6], []];
    protected const EMERGENCY = ['112|9(?:11|9[79])', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:00|2|6111)|410|9(?:00|1[89]|9(?:099|22|9[0-3])))|9(?:0[24-79]|11|3[379]|40|66|8[5-9]|9[02-9])',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['141\d', '1410', [4], []];
    protected const CARRIER_SPECIFIC = ['1(?:10|41)\d|90[24679]', '902', [3, 4], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
