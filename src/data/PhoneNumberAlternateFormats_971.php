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
class PhoneNumberAlternateFormats_971 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 971;
    protected const NUMBER_FORMAT = [['(\d{2})(\d{4})(\d{3})', '$1 $2 $3', ['5'], null, null, false]];

    protected ?string $internationalPrefix = '';
}
