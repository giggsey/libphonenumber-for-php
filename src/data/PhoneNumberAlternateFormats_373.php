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
class PhoneNumberAlternateFormats_373 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 373;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['22|[367]'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[67]'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
