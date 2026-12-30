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
class PhoneNumberAlternateFormats_44 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 44;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['20'], null, null, false],
        ['(\d{3})(\d{4})(\d{3})', '$1 $2 $3', ['1(?:1|[2-69]1)|20|[389]|7(?:[1-57-9]|62[04])'], null, null, false],
        ['(\d{2})(\d{4})(\d{2})(\d{2})', '$1 $2 $3 $4', ['20'], null, null, false],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['1(?:[2-69][02-9]|[78])|3|7(?:[1-57-9]|62[04])'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['8'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
