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
class PhoneNumberAlternateFormats_55 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 55;
    protected const NUMBER_FORMAT = [['(\d{2})(\d{8})', '$1 $2', ['[12467]|3[1-578]|5[13-5]|[89][1-9]'], null, null, false]];

    protected ?string $internationalPrefix = '';
}
