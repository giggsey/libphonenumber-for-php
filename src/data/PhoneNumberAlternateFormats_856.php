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
class PhoneNumberAlternateFormats_856 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 856;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', [], null, null, false],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', [], null, null, false],
        ['(\d{2})(\d{8})', '$1 $2', [], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
