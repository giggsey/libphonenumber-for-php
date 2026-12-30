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
class ShortNumberMetadata_WS extends PhoneMetadata
{
    protected const ID = 'WS';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[19]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:11|9[4-69])', '911', [], []];
    protected const EMERGENCY = ['9(?:11|9[4-69])', '911', [], []];
    protected const SHORT_CODE = ['1(?:1[12]|2[0-6]|[39]0)|9(?:11|9[4-79])', '111', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = ['12[0-6]', '120', [], []];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
