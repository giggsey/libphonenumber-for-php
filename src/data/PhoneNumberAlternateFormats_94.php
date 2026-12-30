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
class PhoneNumberAlternateFormats_94 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 94;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d)(\d{6})', '$1 $2 $3', ['[1-689]'], null, null, false],
        ['(\d{3})(\d{6})', '$1 $2', ['[1-689]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['7'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
