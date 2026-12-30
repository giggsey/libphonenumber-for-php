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
class PhoneNumberAlternateFormats_90 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 90;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[2-4]|5(?:[02-9]|1[06])'], null, null, false],
        ['(\d{3})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['512|[89]'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
