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
class PhoneNumberMetadata_SO extends PhoneMetadata
{
    protected const ID = 'SO';
    protected const COUNTRY_CODE = 252;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[346-9]\d{8}|[12679]\d{7}|[1-5]\d{6}|[1348]\d{5}', null, [6, 7, 8, 9], []];

    protected const MOBILE = [
        '(?:(?:15|(?:3[59]|4[89]|6\d|7[0-35-9]|8[08])\d|9(?:0\d|[2-9]))\d|2(?:4\d|8))\d{5}|(?:[67]\d\d|904)\d{5}',
        '71123456',
        [7, 8, 9],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:1\d|2[0-79]|3[0-46-8]|4[0-7]|5[57-9])\d{5}|(?:[134]\d|8[125])\d{4}',
        '4012345',
        [6, 7],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})', '$1 $2', ['8[125]'], null, null, false],
        ['(\d{6})', '$1', ['[134]'], null, null, false],
        ['(\d)(\d{6})', '$1 $2', ['[15]|2[0-79]|3[0-46-8]|4[0-7]'], null, null, false],
        ['(\d{2})(\d{5,7})', '$1 $2', ['1|28|9[2-9]'], null, null, false],
        ['(\d)(\d{7})', '$1 $2', ['[267]|904'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[346-9]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[346-9]\d{8}|[12679]\d{7}|[1-5]\d{6}|[1348]\d{5})$)(?:(?:(?:1\d|2[0-79]|3[0-46-8]|4[0-7]|5[57-9])\d{5}|(?:[134]\d|8[125])\d{4})$(*MARK:0))/',
        '/^(?=(?:[346-9]\d{8}|[12679]\d{7}|[1-5]\d{6}|[1348]\d{5})$)(?:(?=(?:(?:1\d|2[0-79]|3[0-46-8]|4[0-7]|5[57-9])\d{5}|(?:[134]\d|8[125])\d{4})$)(?:(?:(?:15|(?:3[59]|4[89]|6\d|7[0-35-9]|8[08])\d|9(?:0\d|[2-9]))\d|2(?:4\d|8))\d{5}|(?:[67]\d\d|904)\d{5})$(*MARK:2)|(?:(?:1\d|2[0-79]|3[0-46-8]|4[0-7]|5[57-9])\d{5}|(?:[134]\d|8[125])\d{4})$(*MARK:0)|(?:(?:(?:15|(?:3[59]|4[89]|6\d|7[0-35-9]|8[08])\d|9(?:0\d|[2-9]))\d|2(?:4\d|8))\d{5}|(?:[67]\d\d|904)\d{5})$(*MARK:1))/',
        '/^(?=(?:[346-9]\d{8}|[12679]\d{7}|[1-5]\d{6}|[1348]\d{5})$)(?:(?:(?:(?:15|(?:3[59]|4[89]|6\d|7[0-35-9]|8[08])\d|9(?:0\d|[2-9]))\d|2(?:4\d|8))\d{5}|(?:[67]\d\d|904)\d{5})$(*MARK:1))/',
        '/^(?=(?:[346-9]\d{8}|[12679]\d{7}|[1-5]\d{6}|[1348]\d{5})$)(?:(?:(?:(?:15|(?:3[59]|4[89]|6\d|7[0-35-9]|8[08])\d|9(?:0\d|[2-9]))\d|2(?:4\d|8))\d{5}|(?:[67]\d\d|904)\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:8[125]))(?:(\d{2})(\d{4}))$(*MARK:0)|(?=(?:[134]))(?:(\d{6}))$(*MARK:1)|(?=(?:[15]|2[0-79]|3[0-46-8]|4[0-7]))(?:(\d)(\d{6}))$(*MARK:2)|(?=(?:1|28|9[2-9]))(?:(\d{2})(\d{5,7}))$(*MARK:3)|(?=(?:[267]|904))(?:(\d)(\d{7}))$(*MARK:4)|(?=(?:[346-9]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:5))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
