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
class ShortNumberMetadata_SG extends PhoneMetadata
{
    protected const ID = 'SG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[179]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['99[359]', '993', [3], []];
    protected const EMERGENCY = ['99[359]', '993', [3], []];

    protected const SHORT_CODE = [
        '1(?:(?:[01368]\d|44)\d|[57]\d{2,3}|9(?:0[1-9]|[1-9]\d))|77222|99[02-9]|100',
        '100',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['772\d\d', '77200', [5], []];

    protected ?string $internationalPrefix = '';
}
