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
class PhoneNumberMetadata_HU extends PhoneMetadata
{
    protected const ID = 'HU';
    protected const COUNTRY_CODE = 36;
    protected const NATIONAL_PREFIX = '06';
    protected const GENERAL_DESC = ['[235-7]\d{8}|[1-9]\d{7}', null, [8, 9], [6, 7]];
    protected const MOBILE = ['(?:[257]0|3[01])\d{7}', '201234567', [9], []];
    protected const PREMIUM_RATE = ['9[01]\d{6}', '90123456', [8], []];

    protected const FIXED_LINE = [
        '(?:1\d|[27][2-9]|3[2-7]|4[24-9]|5[2-79]|6[23689]|8[2-57-9]|9[2-69])\d{6}',
        '12345678',
        [8],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['1'], '(06 $1)', null, false, '(06 $1) $2 $3'],
        [
            '(\d{2})(\d{3})(\d{3})',
            '$1 $2 $3',
            ['[27][2-9]|3[2-7]|4[24-9]|5[2-79]|6|8[2-57-9]|9[2-69]'],
            '(06 $1)',
            null,
            false,
            '(06 $1) $2 $3',
        ],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[2-9]'], '06 $1', null, false, '06 $1 $2 $3'],
    ];

    protected const TOLL_FREE = ['(?:[48]0\d|680[29])\d{5}', '80123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['21\d{7}', '211234567', [9], []];
    protected const PAGER = [];
    protected const UAN = ['38\d{7}', '381234567', [9], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['(?:[48]0\d|680[29])\d{5}', null, [], []];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[235-7]\d{8}|[1-9]\d{7})$)(?:(?:9[01]\d{6})$(*MARK:4)|(?:(?:[48]0\d|680[29])\d{5})$(*MARK:3)|(?:(?:1\d|[27][2-9]|3[2-7]|4[24-9]|5[2-79]|6[23689]|8[2-57-9]|9[2-69])\d{6})$(*MARK:0))/',
        '/^(?=(?:[235-7]\d{8}|[1-9]\d{7})$)(?:(?:(?:[48]0\d|680[29])\d{5})$(*MARK:3)|(?:21\d{7})$(*MARK:6)|(?:38\d{7})$(*MARK:9)|(?:(?:[257]0|3[01])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[27][2-9]|3[2-7]|4[24-9]|5[2-79]|6|8[2-57-9]|9[2-69]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[2-9]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '06';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
