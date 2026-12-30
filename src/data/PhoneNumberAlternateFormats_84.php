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
class PhoneNumberAlternateFormats_84 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 84;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['1[26]|6'], null, null, false],
        ['(\d{2})(\d{2})(\d{3})(\d{3})', '$1 $2 $3 $4', ['2[48]'], null, null, false],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
