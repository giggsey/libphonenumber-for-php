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
class ShortNumberMetadata_TT extends PhoneMetadata
{
    protected const ID = 'TT';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['9\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['9(?:88|9[09])', '988', [], []];
    protected const EMERGENCY = ['99[09]', '990', [], []];
    protected const SHORT_CODE = ['9(?:88|9[09])', '988', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
