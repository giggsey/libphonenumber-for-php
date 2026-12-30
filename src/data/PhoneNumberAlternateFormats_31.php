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
class PhoneNumberAlternateFormats_31 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 31;

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{3})', '$1 $2 $3', ['1[035]|2[0346]|3[03568]|4[0356]|5[0358]|7|8[4578]|91'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['1[16-8]|2[259]|3[124]|4[17-9]|5[124679]'], null, null, false],
    ];

    protected ?string $internationalPrefix = '';
}
