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
class ShortNumberMetadata_BD extends PhoneMetadata
{
    protected const ID = 'BD';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1579]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['10[0-26]|[19]99', '100', [3], []];
    protected const EMERGENCY = ['10[0-2]|[19]99', '100', [3], []];

    protected const SHORT_CODE = [
        '1(?:0(?:[0-369]|5[1-4]|7[0-4]|8[0-29])|1[16-9]|2(?:[134]|2[0-5])|3(?:1\d?|6[3-6])|5[2-9])|5012|786|9594|[19]99|1(?:0(?:50|6\d)|33|4(?:0|1\d))\d',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['1(?:11|2[13])|(?:501|959)\d|786', '111', [3, 4], []];
    protected const SMS_SERVICES = ['959\d', '9590', [4], []];

    protected ?string $internationalPrefix = '';
}
