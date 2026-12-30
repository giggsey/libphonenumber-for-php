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
class PhoneNumberAlternateFormats_62 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 62;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3,4})(\d{4})', '$1 $2 $3', ['2[124]|[36]1'], null, null, false],
        ['(\d{2})(\d{3})(\d{5})', '$1 $2 $3', ['2[124]|[36]1'], null, null, false],
        ['(\d{2})(\d{2})(\d{3})(\d{3})', '$1 $2 $3 $4', ['2[124]|[36]1'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['8[1-35-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{5,6})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{3})(\d{3})(\d{2})(\d{3})', '$1 $2 $3 $4', ['8'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
