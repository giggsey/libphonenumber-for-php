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
class PhoneNumberAlternateFormats_64 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 64;

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{4})(\d{3})', '$1 $2 $3', ['[3467]|9[2-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{2})', '$1 $2 $3', ['[89]0'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
