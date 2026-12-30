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
class ShortNumberMetadata_GR extends PhoneMetadata
{
    protected const ID = 'GR';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:0[089]|1(?:2|6\d{3})|66|99)', '100', [3, 6], []];
    protected const EMERGENCY = ['1(?:00|12|66|99)', '100', [3], []];
    protected const SHORT_CODE = ['1(?:0[089]|1(?:2|320|6(?:000|1(?:1[17]|23)))|(?:389|9)9|66)', '100', [], []];
    protected const STANDARD_RATE = ['113\d\d', '11300', [5], []];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
