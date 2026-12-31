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
class PhoneNumberMetadata_VN extends PhoneMetadata
{
    protected const ID = 'VN';
    protected const COUNTRY_CODE = 84;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[12]\d{9}|[135-9]\d{8}|[16]\d{6,7}|7\d{6}', null, [7, 8, 9, 10], []];

    protected const MOBILE = [
        '121[0-3]\d{5}|(?:1[46]0|(?:3\d|7[06-9])\d|5(?:[1689]\d|2[238]|59)|8(?:[1-8]\d|9[6-9])|9(?:[0-8]\d|9[013-9]))\d{6}',
        '912345678',
        [9],
        [],
    ];

    protected const PREMIUM_RATE = ['1900\d{4,6}', '1900123456', [8, 9, 10], []];

    protected const FIXED_LINE = [
        '2(?:0[3-9]|1[0-689]|2[0-25-9]|[38][2-9]|4[2-8]|5[124-9]|6[0-39]|7[0-7]|9[0-4679])\d{7}',
        '2101234567',
        [10],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[17]99'], '0$1', null, true, '0$1 $2'],
        ['(\d{3})(\d{4,5})', '$1 $2', ['69'], '0$1', null, true, '0$1 $2'],
        ['(\d{4})(\d{4,6})', '$1 $2', ['1(?:2[02]|[89])'], null, null, true],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['1[26]|6'], '0$1', null, true, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[1357-9]'], '0$1', null, true, '0$1 $2 $3'],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['2[48]'], '0$1', null, true, '0$1 $2 $3'],
        ['(\d{3})(\d{4})(\d{3})', '$1 $2 $3', ['2'], '0$1', null, true, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['1800\d{4,6}|12(?:0[13]|28)\d{4}', '1800123456', [8, 9, 10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['672\d{6}', '672012345', [9], []];
    protected const PAGER = [];
    protected const UAN = ['[17]99\d{4}|69\d{5,6}', '1992000', [7, 8], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['[17]99\d{4}|69\d{5,6}', null, [7, 8], []];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{4})(\d{4,6})', '$1 $2', ['1(?:2[02]|[89])'], null, null, true],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['1[26]|6'], '0$1', null, true],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[1357-9]'], '0$1', null, true],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['2[48]'], '0$1', null, true],
        ['(\d{3})(\d{4})(\d{3})', '$1 $2 $3', ['2'], '0$1', null, true],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[12]\d{9}|[135-9]\d{8}|[16]\d{6,7}|7\d{6})$)(?:(?:[17]99\d{4}|69\d{5,6})$(*MARK:9))/',
        '/^(?=(?:[12]\d{9}|[135-9]\d{8}|[16]\d{6,7}|7\d{6})$)(?:(?:1900\d{4,6})$(*MARK:4)|(?:1800\d{4,6}|12(?:0[13]|28)\d{4})$(*MARK:3)|(?:[17]99\d{4}|69\d{5,6})$(*MARK:9))/',
        '/^(?=(?:[12]\d{9}|[135-9]\d{8}|[16]\d{6,7}|7\d{6})$)(?:(?:1900\d{4,6})$(*MARK:4)|(?:1800\d{4,6}|12(?:0[13]|28)\d{4})$(*MARK:3)|(?:672\d{6})$(*MARK:6)|(?:121[0-3]\d{5}|(?:1[46]0|(?:3\d|7[06-9])\d|5(?:[1689]\d|2[238]|59)|8(?:[1-8]\d|9[6-9])|9(?:[0-8]\d|9[013-9]))\d{6})$(*MARK:1))/',
        '/^(?=(?:[12]\d{9}|[135-9]\d{8}|[16]\d{6,7}|7\d{6})$)(?:(?:1900\d{4,6})$(*MARK:4)|(?:1800\d{4,6}|12(?:0[13]|28)\d{4})$(*MARK:3)|(?:2(?:0[3-9]|1[0-689]|2[0-25-9]|[38][2-9]|4[2-8]|5[124-9]|6[0-39]|7[0-7]|9[0-4679])\d{7})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[17]99))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:69))(?:(\d{3})(\d{4,5}))$(*MARK:1)|(?=(?:1(?:2[02]|[89])))(?:(\d{4})(\d{4,6}))$(*MARK:2)|(?=(?:1[26]|6))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:3)|(?=(?:[1357-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:4)|(?=(?:2[48]))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:5)|(?=(?:2))(?:(\d{3})(\d{4})(\d{3}))$(*MARK:6))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1(?:2[02]|[89])))(?:(\d{4})(\d{4,6}))$(*MARK:0)|(?=(?:1[26]|6))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[1357-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:2[48]))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:3)|(?=(?:2))(?:(\d{3})(\d{4})(\d{3}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
