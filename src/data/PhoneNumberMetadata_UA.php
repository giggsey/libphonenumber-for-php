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
class PhoneNumberMetadata_UA extends PhoneMetadata
{
    protected const ID = 'UA';
    protected const COUNTRY_CODE = 380;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[89]\d{9}|[3-9]\d{8}', null, [9, 10], [5, 6, 7]];
    protected const MOBILE = ['790\d{6}|(?:39|50|6[36-8]|7[1-357]|9[1-9])\d{7}', '501234567', [9], []];
    protected const PREMIUM_RATE = ['900[239]\d{5,6}', '900212345', [], []];
    protected const FIXED_LINE = ['(?:3[1-8]|4[13-8]|5[1-7]|6[12459])\d{7}', '311234567', [9], [5, 6, 7]];

    protected const NUMBER_FORMAT = [
        [
            '(\d{3})(\d{3})(\d{3})',
            '$1 $2 $3',
            [
                '6[12][29]|(?:3[1-8]|4[136-8]|5[12457]|6[49])2|(?:56|65)[24]',
                '6[12][29]|(?:35|4[1378]|5[12457]|6[49])2|(?:56|65)[24]|(?:3[1-46-8]|46)2[013-9]',
            ],
            '0$1',
            null,
            false,
            '0$1 $2 $3',
        ],
        [
            '(\d{4})(\d{5})',
            '$1 $2',
            [
                '3[1-8]|4(?:[1367]|[45][6-9]|8[4-6])|5(?:[1-5]|6[0135689]|7[4-6])|6(?:[12][3-7]|[459])',
                '3[1-8]|4(?:[1367]|[45][6-9]|8[4-6])|5(?:[1-5]|6(?:[015689]|3[02389])|7[4-6])|6(?:[12][3-7]|[459])',
            ],
            '0$1',
            null,
            false,
            '0$1 $2',
        ],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[3-7]|89|9[1-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800[1-8]\d{5,6}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['89[1-579]\d{6}', '891234567', [9], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[89]\d{9}|[3-9]\d{8})$)(?:(?:900[239]\d{5,6})$(*MARK:4)|(?:800[1-8]\d{5,6})$(*MARK:3)|(?:89[1-579]\d{6})$(*MARK:6)|(?=(?:(?:3[1-8]|4[13-8]|5[1-7]|6[12459])\d{7})$)(?:790\d{6}|(?:39|50|6[36-8]|7[1-357]|9[1-9])\d{7})$(*MARK:2)|(?:(?:3[1-8]|4[13-8]|5[1-7]|6[12459])\d{7})$(*MARK:0)|(?:790\d{6}|(?:39|50|6[36-8]|7[1-357]|9[1-9])\d{7})$(*MARK:1))/',
        '/^(?=(?:[89]\d{9}|[3-9]\d{8})$)(?:(?:900[239]\d{5,6})$(*MARK:4)|(?:800[1-8]\d{5,6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:6[12][29]|(?:35|4[1378]|5[12457]|6[49])2|(?:56|65)[24]|(?:3[1-46-8]|46)2[013-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:3[1-8]|4(?:[1367]|[45][6-9]|8[4-6])|5(?:[1-5]|6(?:[015689]|3[02389])|7[4-6])|6(?:[12][3-7]|[459])))(?:(\d{4})(\d{5}))$(*MARK:1)|(?=(?:[3-7]|89|9[1-9]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected ?string $preferredInternationalPrefix = '0~0';
}
