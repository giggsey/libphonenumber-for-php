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
class ShortNumberMetadata_MV extends PhoneMetadata
{
    protected const ID = 'MV';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[14]\d{2,3}', null, [3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:02|1[89])', '102', [3], []];
    protected const EMERGENCY = ['1(?:02|1[89])', '102', [3], []];
    protected const SHORT_CODE = ['1(?:[0-37-9]|[4-6]\d)\d|4040|1[45]1', '100', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['1[45]1', '141', [3], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
