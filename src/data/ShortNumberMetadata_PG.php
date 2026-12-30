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
class ShortNumberMetadata_PG extends PhoneMetadata
{
    protected const ID = 'PG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[01]\d{2,6}', null, [3, 4, 5, 6, 7], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['000|11[01]', '000', [3], []];
    protected const EMERGENCY = ['000|11[01]', '000', [3], []];
    protected const SHORT_CODE = ['000|1(?:1[01]|5\d\d|6\d{2,5})', '000', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = ['16\d{2,5}', '1600', [4, 5, 6, 7], []];

    protected ?string $internationalPrefix = '';
}
