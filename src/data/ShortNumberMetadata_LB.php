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
class ShortNumberMetadata_LB extends PhoneMetadata
{
    protected const ID = 'LB';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:12|40|75)|999', '112', [], []];
    protected const EMERGENCY = ['1(?:12|40|75)|999', '112', [], []];
    protected const SHORT_CODE = ['1(?:12|40|75)|999', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
