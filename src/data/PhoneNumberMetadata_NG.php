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
class PhoneNumberMetadata_NG extends PhoneMetadata
{
    protected const ID = 'NG';
    protected const COUNTRY_CODE = 234;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:20|9\d)\d{8}|[78]\d{9,13}', null, [10, 11, 12, 13, 14], [6, 7]];

    protected const MOBILE = [
        '(?:702[0-24-9]|819[01])\d{6}|(?:7(?:0[13-9]|[12]\d)|8(?:0[1-9]|1[0-8])|9(?:0[1-9]|1[0-6]))\d{7}',
        '8021234567',
        [10],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '20(?:[1259]\d|3[013-9]|4[1-8]|6[024-689]|7[1-79]|8[2-9])\d{6}',
        '2033123456',
        [10],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['[7-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['20[129]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{2})(\d{4})', '$1 $2 $3', ['2'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{4})(\d{4,5})', '$1 $2 $3', ['[78]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{5})(\d{5,6})', '$1 $2 $3', ['[78]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{7,11}', '80017591759', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['700\d{7,11}', '7001234567', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:(?:20|9\d)\d{8}|[78]\d{9,13})$)(?:(?:800\d{7,11})$(*MARK:3)|(?:700\d{7,11})$(*MARK:9)|(?=(?:20(?:[1259]\d|3[013-9]|4[1-8]|6[024-689]|7[1-79]|8[2-9])\d{6})$)(?:(?:702[0-24-9]|819[01])\d{6}|(?:7(?:0[13-9]|[12]\d)|8(?:0[1-9]|1[0-8])|9(?:0[1-9]|1[0-6]))\d{7})$(*MARK:2)|(?:20(?:[1259]\d|3[013-9]|4[1-8]|6[024-689]|7[1-79]|8[2-9])\d{6})$(*MARK:0)|(?:(?:702[0-24-9]|819[01])\d{6}|(?:7(?:0[13-9]|[12]\d)|8(?:0[1-9]|1[0-8])|9(?:0[1-9]|1[0-6]))\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:20|9\d)\d{8}|[78]\d{9,13})$)(?:(?:800\d{7,11})$(*MARK:3)|(?:700\d{7,11})$(*MARK:9))/',
        '/^(?=(?:(?:20|9\d)\d{8}|[78]\d{9,13})$)(?:(?:800\d{7,11})$(*MARK:3)|(?:700\d{7,11})$(*MARK:9))/',
        '/^(?=(?:(?:20|9\d)\d{8}|[78]\d{9,13})$)(?:(?:800\d{7,11})$(*MARK:3)|(?:700\d{7,11})$(*MARK:9))/',
        '/^(?=(?:(?:20|9\d)\d{8}|[78]\d{9,13})$)(?:(?:800\d{7,11})$(*MARK:3)|(?:700\d{7,11})$(*MARK:9))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[7-9]))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:0)|(?=(?:20[129]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:2))(?:(\d{4})(\d{2})(\d{4}))$(*MARK:2)|(?=(?:[78]))(?:(\d{3})(\d{4})(\d{4,5}))$(*MARK:3)|(?=(?:[78]))(?:(\d{3})(\d{5})(\d{5,6}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '009';
    protected bool $mobileNumberPortableRegion = true;
}
