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
class ShortNumberMetadata_ET extends PhoneMetadata
{
    protected const ID = 'ET';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['9\d\d?', null, [2, 3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:07|11?|2|39?|9[17])', '91', [], []];
    protected const EMERGENCY = ['9(?:11?|2|39?|9[17])', '91', [], []];
    protected const SHORT_CODE = ['9(?:07|11?|2|39?|45|9[17])', '91', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
