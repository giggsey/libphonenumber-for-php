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
class ShortNumberMetadata_NG extends PhoneMetadata
{
    protected const ID = 'NG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['199', '199', [3], []];
    protected const EMERGENCY = ['199', '199', [3], []];
    protected const SHORT_CODE = ['199|40700', '199', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['407\d\d', '40700', [5], []];
    protected const SMS_SERVICES = ['407\d\d', '40700', [5], []];

    protected ?string $internationalPrefix = '';
}
