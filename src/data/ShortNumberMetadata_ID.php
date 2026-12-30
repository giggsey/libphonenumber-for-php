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
class ShortNumberMetadata_ID extends PhoneMetadata
{
    protected const ID = 'ID';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[178]\d\d(?:\d{2,3})?', null, [3, 5, 6], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['11[02389]', '110', [3], []];
    protected const EMERGENCY = ['11[02389]', '110', [3], []];
    protected const SHORT_CODE = ['1(?:1[02389]|40\d\d|50264)|71400|89887', '110', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['(?:714|898)\d\d', '71400', [5], []];
    protected const SMS_SERVICES = ['714\d\d', '71400', [5], []];

    protected ?string $internationalPrefix = '';
}
