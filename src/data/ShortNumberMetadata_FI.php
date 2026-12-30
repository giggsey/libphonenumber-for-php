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
class ShortNumberMetadata_FI extends PhoneMetadata
{
    protected const ID = 'FI';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[17]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11(?:2|6\d{3})', '112', [3, 6], []];
    protected const EMERGENCY = ['112', '112', [3], []];
    protected const SHORT_CODE = ['11(?:2|6(?:00[06]|1(?:1[17]|23)))|(?:1[2-8]\d|75[12])\d\d', '112', [], []];
    protected const STANDARD_RATE = ['1[2-8]\d{3}', '12000', [5], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
