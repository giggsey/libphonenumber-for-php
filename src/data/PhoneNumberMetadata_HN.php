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
class PhoneNumberMetadata_HN extends PhoneMetadata
{
    protected const ID = 'HN';
    protected const COUNTRY_CODE = 504;
    protected const GENERAL_DESC = ['8\d{10}|[237-9]\d{7}', null, [8, 11], []];
    protected const MOBILE = ['[37-9]\d{7}', '91234567', [8], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '2(?:2(?:0[0-59]|1[1-9]|[23]\d|4[02-8]|5[57]|6[2458]|7[0135689]|8[01346-9]|9[0-2])|4(?:0[578]|2[3-59]|3[13-9]|4[0-68]|5[1-3589]|80)|5(?:0[2357-9]|1[1-6]|4[03-58]|5\d|6[014-69]|7[04]|80)|6(?:[056]\d|17|2[067]|3[047]|4[0-378]|[78][0-8]|9[01])|7(?:0[5-79]|2[01]|58|6[46-9]|7[02-9]|8[034]|91)|8(?:79|8[0-357-9]|9[1-57-9]))\d{4}',
        '22123456',
        [8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1-$2', ['[237-9]'], null, null, false],
        ['(\d{3})(\d{4})(\d{4})', '$1 $2 $3', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['8002\d{7}', '80021234567', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['8002\d{7}', null, [11], []];
    protected const INTL_NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1-$2', ['[237-9]'], null, null, false]];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:8\d{10}|[237-9]\d{7})$)(?:(?=(?:2(?:2(?:0[0-59]|1[1-9]|[23]\d|4[02-8]|5[57]|6[2458]|7[0135689]|8[01346-9]|9[0-2])|4(?:0[578]|2[3-59]|3[13-9]|4[0-68]|5[1-3589]|80)|5(?:0[2357-9]|1[1-6]|4[03-58]|5\d|6[014-69]|7[04]|80)|6(?:[056]\d|17|2[067]|3[047]|4[0-378]|[78][0-8]|9[01])|7(?:0[5-79]|2[01]|58|6[46-9]|7[02-9]|8[034]|91)|8(?:79|8[0-357-9]|9[1-57-9]))\d{4})$)(?:[37-9]\d{7})$(*MARK:2)|(?:2(?:2(?:0[0-59]|1[1-9]|[23]\d|4[02-8]|5[57]|6[2458]|7[0135689]|8[01346-9]|9[0-2])|4(?:0[578]|2[3-59]|3[13-9]|4[0-68]|5[1-3589]|80)|5(?:0[2357-9]|1[1-6]|4[03-58]|5\d|6[014-69]|7[04]|80)|6(?:[056]\d|17|2[067]|3[047]|4[0-378]|[78][0-8]|9[01])|7(?:0[5-79]|2[01]|58|6[46-9]|7[02-9]|8[034]|91)|8(?:79|8[0-357-9]|9[1-57-9]))\d{4})$(*MARK:0)|(?:[37-9]\d{7})$(*MARK:1))/',
        11 => '/^(?=(?:8\d{10}|[237-9]\d{7})$)(?:(?:8002\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[237-9]))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{4})(\d{4}))$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[237-9]))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
