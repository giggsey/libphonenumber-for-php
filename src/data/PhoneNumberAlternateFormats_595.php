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
class PhoneNumberAlternateFormats_595 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 595;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{3})', '$1 $2 $3', ['3[289]|4|61|7[1-3]|8[1-36]'], null, null, false],
        ['(\d{2})(\d{6,7})', '$1 $2', ['2[14-68]|3[26-9]|4[1246-8]|6(?:1|75)|7[1-35]|8[1-36]'], null, null, false],
        ['(\d{3})(\d{6})', '$1 $2', ['2[279]|3[13-5]|4[359]|5[1-5]|6(?:[34]|7[1-46-8])|7[46-8]|85'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
