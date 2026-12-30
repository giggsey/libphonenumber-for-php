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
class PhoneNumberMetadata_LI extends PhoneMetadata
{
    protected const ID = 'LI';
    protected const COUNTRY_CODE = 423;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[68]\d{8}|(?:[2378]\d|90)\d{5}', null, [7, 9], []];

    protected const MOBILE = [
        '(?:6(?:(?:4[5-9]|5\d)\d|6(?:[024-68]\d|1[01]|3[7-9]|7[02]))\d|7(?:[37-9]\d|42|56))\d{4}',
        '660234567',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['90(?:02[258]|1(?:23|3[14])|66[136])\d\d', '9002222', [7], []];

    protected const FIXED_LINE = [
        '(?:2(?:01|1[27]|2[024]|3\d|6[02-578]|9[06])|3(?:[24]0|33|7[0135-7]|8[048]|9[0269]))\d{4}',
        '2345678',
        [7],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})', '$1 $2 $3', ['[2379]|8(?:0[09]|7)', '[2379]|8(?:0(?:02|9)|7)'], null, '$CC $1', false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['69'], null, '$CC $1', false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['6'], null, '$CC $1', false],
    ];

    protected const TOLL_FREE = ['8002[28]\d\d|80(?:05\d|9)\d{4}', '8002222', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['870(?:28|87)\d\d', '8702812', [7], []];
    protected const VOICEMAIL = ['697(?:42|56|[78]\d)\d{4}', '697861234', [9], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[68]\d{8}|(?:[2378]\d|90)\d{5})$)(?:(?:90(?:02[258]|1(?:23|3[14])|66[136])\d\d)$(*MARK:4)|(?:8002[28]\d\d|80(?:05\d|9)\d{4})$(*MARK:3)|(?:870(?:28|87)\d\d)$(*MARK:9)|(?=(?:(?:2(?:01|1[27]|2[024]|3\d|6[02-578]|9[06])|3(?:[24]0|33|7[0135-7]|8[048]|9[0269]))\d{4})$)(?:(?:6(?:(?:4[5-9]|5\d)\d|6(?:[024-68]\d|1[01]|3[7-9]|7[02]))\d|7(?:[37-9]\d|42|56))\d{4})$(*MARK:2)|(?:(?:2(?:01|1[27]|2[024]|3\d|6[02-578]|9[06])|3(?:[24]0|33|7[0135-7]|8[048]|9[0269]))\d{4})$(*MARK:0)|(?:(?:6(?:(?:4[5-9]|5\d)\d|6(?:[024-68]\d|1[01]|3[7-9]|7[02]))\d|7(?:[37-9]\d|42|56))\d{4})$(*MARK:1))/',
        9 => '/^(?=(?:[68]\d{8}|(?:[2378]\d|90)\d{5})$)(?:(?:8002[28]\d\d|80(?:05\d|9)\d{4})$(*MARK:3)|(?:697(?:42|56|[78]\d)\d{4})$(*MARK:28)|(?:(?:6(?:(?:4[5-9]|5\d)\d|6(?:[024-68]\d|1[01]|3[7-9]|7[02]))\d|7(?:[37-9]\d|42|56))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2379]|8(?:0(?:02|9)|7)))(?:(\d{3})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:69))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:6))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '(1001)|0';
    protected ?string $internationalPrefix = '00';
}
