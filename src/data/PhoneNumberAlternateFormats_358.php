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
class PhoneNumberAlternateFormats_358 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 358;

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{3,4})', '$1 $2 $3', ['[2568][1-8]|3(?:0[1-9]|[1-9])|9'], null, null, false],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[12]0[1-9]|4|1[3-9]|29|50|7[15]'], null, null, false],
        ['(\d)(\d{4})(\d{3})', '$1 $2 $3', ['[2568][1-8]|3(?:0[1-9]|[1-9])|9'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
