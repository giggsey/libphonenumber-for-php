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
class PhoneNumberMetadata_MN extends PhoneMetadata
{
    protected const ID = 'MN';
    protected const COUNTRY_CODE = 976;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[12]\d{7,9}|[5-9]\d{7}', null, [8, 9, 10], [4, 5, 6]];

    protected const MOBILE = [
        '(?:87[01]|92[0139])\d{5}|(?:5[05]|6[069]|7[28]|8[0135689]|9[013-9])\d{6}',
        '88123456',
        [8],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '[12](?:2[1-3]|(?:3[2-8]|4[2-68]|5[1-4689])\d)\d{5,6}|7(?:0(?:[0-5]\d|7[078]|80)|128)\d{4}|[12]27\d{6}|(?:11|2[16]|5[368])\d{6}',
        '53123456',
        [],
        [4, 5, 6],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{4})', '$1 $2 $3', ['11|2[16]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{4})', '$1 $2', ['[5-9]'], null, null, false],
        ['(\d{3})(\d{5,6})', '$1 $2', ['[12]2[1-3]'], '0$1', null, false, '0$1 $2'],
        [
            '(\d{4})(\d{5,6})',
            '$1 $2',
            ['[12](?:27|3[2-8]|4[2-68]|5[1-4689])', '[12](?:27|3[2-8]|4[2-68]|5[1-4689])[0-3]'],
            '0$1',
            null,
            false,
            '0$1 $2',
        ],
        ['(\d{5})(\d{4,5})', '$1 $2', ['[12]'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['712[0-79]\d{4}|7(?:1[013-9]|[5-79]\d)\d{5}', '75123456', [8], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[12]\d{7,9}|[5-9]\d{7})$)(?:(?:712[0-79]\d{4}|7(?:1[013-9]|[5-79]\d)\d{5})$(*MARK:6)|(?=(?:[12](?:2[1-3]|(?:3[2-8]|4[2-68]|5[1-4689])\d)\d{5,6}|7(?:0(?:[0-5]\d|7[078]|80)|128)\d{4}|[12]27\d{6}|(?:11|2[16]|5[368])\d{6})$)(?:(?:87[01]|92[0139])\d{5}|(?:5[05]|6[069]|7[28]|8[0135689]|9[013-9])\d{6})$(*MARK:2)|(?:[12](?:2[1-3]|(?:3[2-8]|4[2-68]|5[1-4689])\d)\d{5,6}|7(?:0(?:[0-5]\d|7[078]|80)|128)\d{4}|[12]27\d{6}|(?:11|2[16]|5[368])\d{6})$(*MARK:0)|(?:(?:87[01]|92[0139])\d{5}|(?:5[05]|6[069]|7[28]|8[0135689]|9[013-9])\d{6})$(*MARK:1))/',
        '/^(?=(?:[12]\d{7,9}|[5-9]\d{7})$)(?:(?:[12](?:2[1-3]|(?:3[2-8]|4[2-68]|5[1-4689])\d)\d{5,6}|7(?:0(?:[0-5]\d|7[078]|80)|128)\d{4}|[12]27\d{6}|(?:11|2[16]|5[368])\d{6})$(*MARK:0))/',
        '/^(?=(?:[12]\d{7,9}|[5-9]\d{7})$)(?:(?:[12](?:2[1-3]|(?:3[2-8]|4[2-68]|5[1-4689])\d)\d{5,6}|7(?:0(?:[0-5]\d|7[078]|80)|128)\d{4}|[12]27\d{6}|(?:11|2[16]|5[368])\d{6})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:11|2[16]))(?:(\d{2})(\d{2})(\d{4}))$(*MARK:0)|(?=(?:[5-9]))(?:(\d{4})(\d{4}))$(*MARK:1)|(?=(?:[12]2[1-3]))(?:(\d{3})(\d{5,6}))$(*MARK:2)|(?=(?:[12](?:27|3[2-8]|4[2-68]|5[1-4689])[0-3]))(?:(\d{4})(\d{5,6}))$(*MARK:3)|(?=(?:[12]))(?:(\d{5})(\d{4,5}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '001';
}
