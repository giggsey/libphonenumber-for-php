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
class PhoneNumberAlternateFormats_27 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 27;
    protected const NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['86[1-9]'], null, null, false]];

    protected ?string $internationalPrefix = '';
}
