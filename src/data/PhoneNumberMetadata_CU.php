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
class PhoneNumberMetadata_CU extends PhoneMetadata
{
    protected const ID = 'CU';
    protected const COUNTRY_CODE = 53;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[2-7]|8\d\d)\d{7}|[2-47]\d{6}|[34]\d{5}', null, [6, 7, 8, 10], [4, 5]];
    protected const MOBILE = ['(?:5\d|6[2-4])\d{6}', '51234567', [8], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6}',
        '71234567',
        [],
        [4, 5],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4,6})', '$1 $2', ['2[1-4]|[34]'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d)(\d{6,7})', '$1 $2', ['7'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d)(\d{7})', '$1 $2', ['[56]'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{7})', '$1 $2', ['8'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = ['807\d{7}', '8071234567', [10], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:[2-7]|8\d\d)\d{7}|[2-47]\d{6}|[34]\d{5})$)(?:(?:(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6})$(*MARK:0))/',
        7 => '/^(?=(?:(?:[2-7]|8\d\d)\d{7}|[2-47]\d{6}|[34]\d{5})$)(?:(?:(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6})$(*MARK:0))/',
        8 => '/^(?=(?:(?:[2-7]|8\d\d)\d{7}|[2-47]\d{6}|[34]\d{5})$)(?:(?=(?:(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6})$)(?:(?:5\d|6[2-4])\d{6})$(*MARK:2)|(?:(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6})$(*MARK:0)|(?:(?:5\d|6[2-4])\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:(?:[2-7]|8\d\d)\d{7}|[2-47]\d{6}|[34]\d{5})$)(?:(?:800\d{7})$(*MARK:3)|(?:807\d{7})$(*MARK:5)|(?:(?:3[23]|4[89])\d{4,6}|(?:31|4[36]|8(?:0[25]|78)\d)\d{6}|(?:2[1-4]|4[1257]|7\d)\d{5,6})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2[1-4]|[34]))(?:(\d{2})(\d{4,6}))$(*MARK:0)|(?=(?:7))(?:(\d)(\d{6,7}))$(*MARK:1)|(?=(?:[56]))(?:(\d)(\d{7}))$(*MARK:2)|(?=(?:8))(?:(\d{3})(\d{7}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '119';
}
