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
class ShortNumberMetadata_MK extends PhoneMetadata
{
    protected const ID = 'MK';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d(?:\d(?:\d{2})?)?', null, [3, 4, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1(?:2|6\d{3})|9[2-4])', '112', [3, 6], []];
    protected const EMERGENCY = ['1(?:12|9[2-4])', '112', [3], []];
    protected const SHORT_CODE = ['1(?:1(?:2|8\d)|3\d|9[2-4])|1(?:16|2\d)\d{3}', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
