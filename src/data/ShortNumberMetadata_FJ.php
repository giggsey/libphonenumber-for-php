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
class ShortNumberMetadata_FJ extends PhoneMetadata
{
    protected const ID = 'FJ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[0-579]\d(?:\d(?:\d{2})?)?', null, [2, 3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['91[17]', '911', [3], []];
    protected const EMERGENCY = ['91[17]', '911', [3], []];
    protected const SHORT_CODE = ['0(?:1[34]|8[1-4])|1(?:0[1-3]|[25]9)|2[289]|30|40404|91[137]|[45]4|75', '22', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['404\d\d', '40400', [5], []];

    protected ?string $internationalPrefix = '';
}
