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
class ShortNumberMetadata_ER extends PhoneMetadata
{
    protected const ID = 'ER';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[12]\d\d(?:\d{3})?', null, [3, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[2-46]|(?:12[47]|20[12])\d{3}', '112', [], []];
    protected const EMERGENCY = ['1(?:1[2-46]|24422)|20(?:1(?:606|917)|2914)|(?:1277|2020)99', '112', [], []];
    protected const SHORT_CODE = ['1(?:1[2-6]|24422)|20(?:1(?:606|917)|2914)|(?:1277|2020)99', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
