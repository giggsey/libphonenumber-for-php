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
class ShortNumberMetadata_DM extends PhoneMetadata
{
    protected const ID = 'DM';
    protected const COUNTRY_CODE = 0;
    protected const GENERAL_DESC = ['[39]\d\d', null, [3], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = ['333|9(?:11|88|99)', '333', [], []];
    protected const EMERGENCY = ['333|9(?:11|99)', '333', [], []];
    protected const SHORT_CODE = ['333|9(?:11|88|99)', '333', [], []];
    protected const STANDARD_RATE = [];
    protected const CARRIER_SPECIFIC = [];
    protected const SMS_SERVICES = [];

    protected ?string $internationalPrefix = '';
}
