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
class PhoneNumberAlternateFormats_52 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 52;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['33|5[56]|81'], null, null, false],
        ['(\d{3})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[24679]|3[0-2457-9]|5[089]|8[02-46-9]'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
