<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_MX extends PhoneMetadata
{
    protected const ID = 'MX';
    protected const COUNTRY_CODE = 52;
    protected const NATIONAL_PREFIX = '01';
    protected const GENERAL_DESC = ['[1-9]\d{9,10}', null, [10, 11], [7]];
    protected const MOBILE = ['1\d{10}', '11234567890', [11], []];
    protected const PREMIUM_RATE = ['900\d{7}', '9001234567', [10], []];
    protected const FIXED_LINE = ['[2-9]\d{9}', '2123456789', [10], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[89]00'], '01 $1', null, true, '01 $1 $2 $3'],
        ['(\d{3})(\d{2})(\d{5})', '$2 $3', ['901'], '01 $1', null, true, '01 $2 $3'],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['33|55|81'], '01 $1', null, true, '01 $1 $2 $3'],
        [
            '(\d{3})(\d{3})(\d{4})',
            '$1 $2 $3',
            ['[2467]|3[0-24-9]|5[0-46-9]|8[2-9]|9[1-9]'],
            '01 $1',
            null,
            true,
            '01 $1 $2 $3',
        ],
        ['(\d)(\d{2})(\d{4})(\d{4})', '045 $2 $3 $4', ['1(?:33|55|81)'], '$1', null, true, '045 $2 $3 $4'],
        [
            '(\d)(\d{3})(\d{3})(\d{4})',
            '045 $2 $3 $4',
            ['1(?:[124579]|3[0-24-9]|5[0-46-9]|8[02-9])'],
            '$1',
            null,
            true,
            '045 $2 $3 $4',
        ],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[89]00'], '01 $1', null, true],
        ['(\d{3})(\d{2})(\d{5})', '$2 $3', ['901'], null, null, null],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['33|55|81'], '01 $1', null, true],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[2467]|3[0-24-9]|5[0-46-9]|8[2-9]|9[1-9]'], '01 $1', null, true],
        ['(\d)(\d{2})(\d{4})(\d{4})', '$1 $2 $3 $4', ['1(?:33|55|81)'], null, null, null],
        ['(\d)(\d{3})(\d{3})(\d{4})', '$1 $2 $3 $4', ['1(?:[124579]|3[0-24-9]|5[0-46-9]|8[02-9])'], null, null, null],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:[1-9]\d{9,10})$)(?:(?:900\d{7})$(*MARK:4)|(?:800\d{7})$(*MARK:3)|(?:[2-9]\d{9})$(*MARK:0))/',
        '/^(?=(?:[1-9]\d{9,10})$)(?:(?:1\d{10})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]00))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:0)|(?=(?:901))(?:(\d{3})(\d{2})(\d{5}))$(*MARK:1)|(?=(?:33|55|81))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:2)|(?=(?:[2467]|3[0-24-9]|5[0-46-9]|8[2-9]|9[1-9]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:3)|(?=(?:1(?:33|55|81)))(?:(\d)(\d{2})(\d{4})(\d{4}))$(*MARK:4)|(?=(?:1(?:[124579]|3[0-24-9]|5[0-46-9]|8[02-9])))(?:(\d)(\d{3})(\d{3})(\d{4}))$(*MARK:5))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]00))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:0)|(?=(?:901))(?:(\d{3})(\d{2})(\d{5}))$(*MARK:1)|(?=(?:33|55|81))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:2)|(?=(?:[2467]|3[0-24-9]|5[0-46-9]|8[2-9]|9[1-9]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:3)|(?=(?:1(?:33|55|81)))(?:(\d)(\d{2})(\d{4})(\d{4}))$(*MARK:4)|(?=(?:1(?:[124579]|3[0-24-9]|5[0-46-9]|8[02-9])))(?:(\d)(\d{3})(\d{3})(\d{4}))$(*MARK:5))/';

    protected ?string $nationalPrefixForParsing = '01|04[45](\d{10})';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '1$1';
}
