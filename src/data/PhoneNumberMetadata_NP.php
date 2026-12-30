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
class PhoneNumberMetadata_NP extends PhoneMetadata
{
    protected const ID = 'NP';
    protected const COUNTRY_CODE = 977;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:1\d|9)\d{9}|[1-9]\d{7}', null, [8, 10, 11], [6, 7]];
    protected const MOBILE = ['9(?:00|6[0-3]|7[0-24-6]|8[0-24-68])\d{7}', '9841234567', [10], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:1[0-6]\d|99[02-6])\d{5}|(?:2[13-79]|3[135-8]|4[146-9]|5[135-7]|6[13-9]|7[15-9]|8[1-46-9]|9[1-7])[2-6]\d{5}',
        '14567890',
        [8],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{7})', '$1-$2', ['1[2-6]'], '0$1', null, false, '0$1-$2'],
        ['(\d{2})(\d{6})', '$1-$2', ['1[01]|[2-8]|9(?:[1-59]|[67][2-6])'], '0$1', null, false, '0$1-$2'],
        ['(\d{3})(\d{7})', '$1-$2', ['9'], null, null, false],
        ['(\d{4})(\d{2})(\d{5})', '$1-$2-$3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['1(?:66001|800\d\d)\d{5}', '16600101234', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d)(\d{7})', '$1-$2', ['1[2-6]'], '0$1', null, false],
        ['(\d{2})(\d{6})', '$1-$2', ['1[01]|[2-8]|9(?:[1-59]|[67][2-6])'], '0$1', null, false],
        ['(\d{3})(\d{7})', '$1-$2', ['9'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:1\d|9)\d{9}|[1-9]\d{7})$)(?:(?:(?:1[0-6]\d|99[02-6])\d{5}|(?:2[13-79]|3[135-8]|4[146-9]|5[135-7]|6[13-9]|7[15-9]|8[1-46-9]|9[1-7])[2-6]\d{5})$(*MARK:0))/',
        10 => '/^(?=(?:(?:1\d|9)\d{9}|[1-9]\d{7})$)(?:(?:9(?:00|6[0-3]|7[0-24-6]|8[0-24-68])\d{7})$(*MARK:1))/',
        11 => '/^(?=(?:(?:1\d|9)\d{9}|[1-9]\d{7})$)(?:(?:1(?:66001|800\d\d)\d{5})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:1[2-6]))(?:(\d)(\d{7}))$(*MARK:0)|(?=(?:1[01]|[2-8]|9(?:[1-59]|[67][2-6])))(?:(\d{2})(\d{6}))$(*MARK:1)|(?=(?:9))(?:(\d{3})(\d{7}))$(*MARK:2)|(?=(?:1))(?:(\d{4})(\d{2})(\d{5}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:1[2-6]))(?:(\d)(\d{7}))$(*MARK:0)|(?=(?:1[01]|[2-8]|9(?:[1-59]|[67][2-6])))(?:(\d{2})(\d{6}))$(*MARK:1)|(?=(?:9))(?:(\d{3})(\d{7}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
