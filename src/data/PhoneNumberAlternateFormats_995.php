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
class PhoneNumberAlternateFormats_995 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 995;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['32'], null, null, false],
        ['(\d{2})(\d)(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['32'], null, null, false],
        ['(\d{3})(\d{6})', '$1 $2', ['[348]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[348]'], null, null, false],
        ['(\d{2})(\d{2})(\d{3})(\d{2})', '$1 $2 $3 $4', ['32'], null, null, false],
        ['(\d{5})(\d{2})(\d{2})', '$1 $2 $3', ['32'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
