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
class PhoneNumberAlternateFormats_34 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 34;

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[4-7]|80[367]|90[12589]|[89][1-8]'], null, null, false],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['9(?:0[12589]|[1-8])'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
