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
class ShortNumberMetadata_PK extends PhoneMetadata
{
    protected const ID = 'PK';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d{1,3}', null, [2, 3, 4], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1(?:2\d?|5)|[56])', '15', [], []];
    protected const EMERGENCY = ['1(?:1(?:22?|5)|[56])', '15', [], []];
    protected const SHORT_CODE = ['1(?:122|3[014]|[56])|11[2457-9]', '15', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
