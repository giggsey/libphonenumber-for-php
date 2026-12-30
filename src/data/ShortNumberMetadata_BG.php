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
class ShortNumberMetadata_BG extends PhoneMetadata
{
    protected const ID = 'BG';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['1\d\d(?:\d{3})?', null, [3, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['1(?:1(?:2|6\d{3})|50|6[06])', '112', [], []];
    protected const EMERGENCY = ['1(?:12|50|6[06])', '112', [3], []];
    protected const SHORT_CODE = ['1(?:1(?:2|6(?:000|111))|50|6[06])', '112', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
