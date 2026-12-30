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
class ShortNumberMetadata_ZW extends PhoneMetadata
{
    protected const ID = 'ZW';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[139]\d\d(?:\d{2})?', null, [3, 5], []];
    protected const PREMIUM_RATE = ['3[013-57-9]\d{3}', '30000', [5], []];
    protected const TOLL_FREE = ['112|9(?:5[023]|61|9[3-59])', '112', [3], []];
    protected const EMERGENCY = ['112|99[3-59]', '112', [3], []];
    protected const SHORT_CODE = ['11[2469]|3[013-57-9]\d{3}|9(?:5[023]|6[0-25]|9[3-59])', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['114|9(?:5[023]|6[0-25])', '114', [3], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
