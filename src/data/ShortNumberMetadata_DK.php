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
class ShortNumberMetadata_DK extends PhoneMetadata
{
    protected const ID = 'DK';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d{2,5}', null, [3, 4, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:[24]|6\d{3})', '112', [3, 6], []];
    protected const EMERGENCY = ['11[24]', '112', [3], []];

    protected const SHORT_CODE = [
        '1(?:1(?:[248]|6(?:00[06]|111))|619[0-2]|8(?:01|1[0238]|28|30|5[13]|8[18]))',
        '112',
        [],
        [],
    ];

    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
