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
class PhoneNumberAlternateFormats_81 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 81;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{4})', '$1 $2 $3', ['(?:12|57|99)0'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['(?:12|57|99)0'], null, null, false],
        ['(\d{3})(\d{4})(\d{2})', '$1 $2 $3', ['(?:12|57|99)0'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
