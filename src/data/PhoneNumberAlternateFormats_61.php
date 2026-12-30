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
class PhoneNumberAlternateFormats_61 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 61;

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', [], null, null, false],
        ['(\d{4})(\d{6})', '$1 $2', [], null, null, false],
        ['(\d)(\d{3})(\d{3})(\d{3})', '$1 $2 $3 $4', [], null, null, false],
        ['(\d)(\d{8})', '$1 $2', ['[2378]'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
