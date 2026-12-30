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
class ShortNumberMetadata_KZ extends PhoneMetadata
{
    protected const ID = 'KZ';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[1-4]\d{2,4}', null, [3, 4, 5], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[1-3]|12)|212\d', '101', [3, 4], []];
    protected const EMERGENCY = ['1(?:0[1-3]|12)', '101', [3], []];
    protected const SHORT_CODE = ['1(?:0[1-4]|12)|2121|(?:3040|404)0', '101', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['(?:304\d|404)\d', '4040', [4, 5], []];
    protected const SMS_SERVICES = ['(?:304\d|404)\d', '4040', [4, 5], []];

    protected ?string $internationalPrefix = '';
}
