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
class ShortNumberMetadata_ES extends PhoneMetadata
{
    protected const ID = 'ES';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[0-379]\d{2,5}', null, [3, 4, 5, 6], []];

    protected const PREMIUM_RATE = [
        '[12]2\d{1,4}|90(?:5\d|7)|(?:118|2(?:[357]\d|80)|3[357]\d)\d\d|[79]9[57]\d{3}',
        '120',
        [],
        [],
    ];

    protected const TOLL_FREE = [
        '0(?:16|20|6[57]|8[58])|1(?:006|12|[3-7]\d\d)|2373|(?:116|20\d)\d{3}',
        '016',
        [3, 4, 6],
        [],
    ];

    protected const EMERGENCY = ['08[58]|112', '085', [3], []];

    protected const SHORT_CODE = [
        '0(?:1[0-267]|2[0148]|6[0-257]|8[058]|9[12])|1(?:0[03-57]\d{1,3}|1(?:2|6(?:000|111)|8\d\d)|2\d{1,4}|[3-9]\d\d)|(?:2[0-2]\d|3[357]|[79]9[57])\d{3}|1(?:3[34]|77)|2(?:[2357]\d|80)\d\d|90(?:5[124578]|7)|2(?:2\d\d?|373)',
        '010',
        [],
        [],
    ];

    protected const STANDARD_RATE = ['0(?:1[0-27]|2[148]|6[0-2]|80|9[12])|21\d{4}', '010', [3, 6], []];
    protected const CARRIER_SPECIFIC = ['1(?:3[34]|77)|[12]2\d{1,4}', '120', [], []];
    protected const SMS_SERVICES = ['(?:2[0-2]\d|3[357]|[79]9[57])\d{3}|2(?:[2357]\d|80)\d\d', '22000', [5, 6], []];

    protected ?string $internationalPrefix = '';
}
