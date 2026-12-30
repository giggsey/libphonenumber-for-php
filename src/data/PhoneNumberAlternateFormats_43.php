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
class PhoneNumberAlternateFormats_43 extends PhoneMetadata
{
    protected const ID = '';
    protected const COUNTRY_CODE = 43;

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{2})(\d{2,3})', '$1 $2 $3 $4', ['1'], null, null, false],
        ['(\d)(\d{4,6})', '$1 $2', ['5[079]'], null, null, false],
        ['(\d)(\d{7,8})', '$1 $2', ['5[079]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2,3})', '$1 $2 $3 $4', ['5[079]'], null, null, false],
        ['(\d{2})(\d{6,7})', '$1 $2', ['5[079]'], null, null, false],
        ['(\d)(\d{9,12})', '$1 $2', ['5[079]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{4})', '$1 $2 $3 $4', ['5[079]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})(\d{2,4})', '$1 $2 $3 $4 $5', ['5[079]'], null, null, false],
        ['(\d{2})(\d{5})(\d{4,6})', '$1 $2 $3', ['5[079]'], null, null, false],
        [
            '(\d{3})(\d{3})(\d{3})(\d{3,4})',
            '$1 $2 $3 $4',
            ['(?:31|4)6|51|6(?:485|5[0-3579]|[6-9])|7(?:20|32|8)|[89]'],
            null,
            null,
            false,
        ],
        [
            '(\d{3})(\d{3})(\d{2})(\d{2,3})',
            '$1 $2 $3 $4',
            ['(?:31|4)6|51|6(?:485|5[0-3579]|[6-9])|7(?:20|32|8)|[89]'],
            null,
            null,
            false,
        ],
        [
            '(\d{3})(\d{2})(\d{2})(\d{2,3})',
            '$1 $2 $3 $4',
            ['(?:31|4)6|51|6(?:485|5[0-3579]|[6-9])|7(?:20|32|8)|[89]'],
            null,
            null,
            false,
        ],
        [
            '(\d{4})(\d{3})(\d{3,4})',
            '$1 $2 $3',
            ['2|3(?:1[1-578]|[3-68])|4[2378]|5[2-6]|6(?:[12]|4(?:[135-7]|8[34])|5[468])|7(?:2[1-8]|35|[4-79])'],
            null,
            null,
            false,
        ],
    ];

    protected ?string $internationalPrefix = '';
}
