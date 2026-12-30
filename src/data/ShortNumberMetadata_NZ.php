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
class ShortNumberMetadata_NZ extends PhoneMetadata
{
    protected const ID = 'NZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['\d{3,4}', null, [3, 4], []];
    protected const PREMIUM_RATE = ['018', '018', [3], []];
    protected const TOLL_FREE = ['111', '111', [3], []];
    protected const EMERGENCY = ['111', '111', [3], []];
    protected const SHORT_CODE = ['018|1(?:11|(?:23|94)4|3\d\d|7[03]7)|[2-57-9]\d{2,3}|6(?:161|26[0-3]|742)', '018', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['018|(?:1(?:23|3\d|7[03]|94)|6(?:[12]6|74))\d|[2-57-9]\d{2,3}', '018', [], []];

    protected ?string $internationalPrefix = '';
}
