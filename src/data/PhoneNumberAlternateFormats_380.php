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
class PhoneNumberAlternateFormats_380 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 380;

    protected const NUMBER_FORMAT = [
        [
            '(\d{2})(\d{3})(\d{2})(\d{2})',
            '$1 $2 $3 $4',
            ['[38]9|4[45][0-5]|5(?:0|6(?:3[14-7]|7))|6(?:[12][018]|[36-8])|7|9[1-9]|(?:48|57)[0137-9]'],
            null,
            null,
            false,
        ],
        [
            '(\d{2})(\d{2})(\d{3})(\d{2})',
            '$1 $2 $3 $4',
            ['[38]9|4[45][0-5]|5(?:0|6(?:3[14-7]|7))|6(?:[12][018]|[36-8])|7|9[1-9]|(?:48|57)[0137-9]'],
            null,
            null,
            false,
        ],
    ];

    protected ?string $internationalPrefix = '';
}
