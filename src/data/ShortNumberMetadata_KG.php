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
class ShortNumberMetadata_KG extends PhoneMetadata
{
    protected const ID = 'KG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['10[1-3]', '101', [3], []];
    protected const EMERGENCY = ['10[1-3]', '101', [3], []];
    protected const SHORT_CODE = ['10[1-3]|4040', '101', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['404\d', '4040', [4], []];
    protected const SMS_SERVICES = ['404\d', '4040', [4], []];

    protected ?string $internationalPrefix = '';
}
