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
class PhoneNumberMetadata_CD extends PhoneMetadata
{
    protected const ID = 'CD';
    protected const COUNTRY_CODE = 243;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:(?:[189]|5\d)\d|2)\d{7}|[1-68]\d{6}', null, [7, 8, 9, 10], []];
    protected const MOBILE = ['88\d{5}|(?:8[0-79]|9[016-9])\d{7}', '991234567', [7, 9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6}', '1234567', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{3})', '$1 $2 $3', ['88'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{5})', '$1 $2', ['[1-6]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{2})(\d{4})', '$1 $2 $3', ['2'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['1'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{2})(\d{3})(\d{3})', '$1 $2 $3 $4', ['5'], '0$1', null, false, '0$1 $2 $3 $4'],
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
        7 => '/^(?=(?:(?:(?:[189]|5\d)\d|2)\d{7}|[1-68]\d{6})$)(?:(?=(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$)(?:88\d{5}|(?:8[0-79]|9[016-9])\d{7})$(*MARK:2)|(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$(*MARK:0)|(?:88\d{5}|(?:8[0-79]|9[016-9])\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:(?:[189]|5\d)\d|2)\d{7}|[1-68]\d{6})$)(?:(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$(*MARK:0))/',
        '/^(?=(?:(?:(?:[189]|5\d)\d|2)\d{7}|[1-68]\d{6})$)(?:(?=(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$)(?:88\d{5}|(?:8[0-79]|9[016-9])\d{7})$(*MARK:2)|(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$(*MARK:0)|(?:88\d{5}|(?:8[0-79]|9[016-9])\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:(?:[189]|5\d)\d|2)\d{7}|[1-68]\d{6})$)(?:(?:(?:(?:12|573)\d\d|276)\d{5}|[1-6]\d{6})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:88))(?:(\d{2})(\d{2})(\d{3}))$(*MARK:0)|(?=(?:[1-6]))(?:(\d{2})(\d{5}))$(*MARK:1)|(?=(?:2))(?:(\d{2})(\d{2})(\d{4}))$(*MARK:2)|(?=(?:1))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:3)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:4)|(?=(?:5))(?:(\d{2})(\d{2})(\d{3})(\d{3}))$(*MARK:5))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
