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
class PhoneNumberMetadata_MK extends PhoneMetadata
{
    protected const ID = 'MK';
    protected const COUNTRY_CODE = 389;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[2-578]\d{7}', null, [8], [6, 7]];

    protected const MOBILE = [
        '7(?:3555|(?:474|9[019]7)7)\d{3}|7(?:[0-25-8]\d\d|3(?:[1-478]\d|6[01])|4(?:2\d|60|7[01578])|9(?:[2-4]\d|5[01]|7[015]))\d{4}',
        '72345678',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['5\d{7}', '50012345', [], []];

    protected const FIXED_LINE = [
        '(?:(?:2(?:62|77)0|3444)\d|4[56]440)\d{3}|(?:34|4[357])700\d{3}|(?:2(?:[0-3]\d|5[0-578]|6[01]|82)|3(?:1[3-68]|[23][2-68]|4[23568])|4(?:[23][2-68]|4[3-68]|5[2568]|6[25-8]|7[24-68]|8[4-68]))\d{5}',
        '22012345',
        [],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['2|34[47]|4(?:[37]7|5[47]|64)'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[347]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d)(\d{2})(\d{2})', '$1 $2 $3 $4', ['[58]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800\d{5}', '80012345', [], []];
    protected const SHARED_COST = ['8(?:0[1-9]|[1-9]\d)\d{5}', '80123456', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[2-578]\d{7})$)(?:(?:5\d{7})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?:8(?:0[1-9]|[1-9]\d)\d{5})$(*MARK:5)|(?=(?:(?:(?:2(?:62|77)0|3444)\d|4[56]440)\d{3}|(?:34|4[357])700\d{3}|(?:2(?:[0-3]\d|5[0-578]|6[01]|82)|3(?:1[3-68]|[23][2-68]|4[23568])|4(?:[23][2-68]|4[3-68]|5[2568]|6[25-8]|7[24-68]|8[4-68]))\d{5})$)(?:7(?:3555|(?:474|9[019]7)7)\d{3}|7(?:[0-25-8]\d\d|3(?:[1-478]\d|6[01])|4(?:2\d|60|7[01578])|9(?:[2-4]\d|5[01]|7[015]))\d{4})$(*MARK:2)|(?:(?:(?:2(?:62|77)0|3444)\d|4[56]440)\d{3}|(?:34|4[357])700\d{3}|(?:2(?:[0-3]\d|5[0-578]|6[01]|82)|3(?:1[3-68]|[23][2-68]|4[23568])|4(?:[23][2-68]|4[3-68]|5[2568]|6[25-8]|7[24-68]|8[4-68]))\d{5})$(*MARK:0)|(?:7(?:3555|(?:474|9[019]7)7)\d{3}|7(?:[0-25-8]\d\d|3(?:[1-478]\d|6[01])|4(?:2\d|60|7[01578])|9(?:[2-4]\d|5[01]|7[015]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2|34[47]|4(?:[37]7|5[47]|64)))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[347]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[58]))(?:(\d{3})(\d)(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
