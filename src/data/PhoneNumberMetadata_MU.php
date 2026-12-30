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
class PhoneNumberMetadata_MU extends PhoneMetadata
{
    protected const ID = 'MU';
    protected const COUNTRY_CODE = 230;
    protected const GENERAL_DESC = ['(?:[57]|8\d\d)\d{7}|[2-468]\d{6}', null, [7, 8, 10], []];

    protected const MOBILE = [
        '5(?:4(?:2[1-389]|7[1-9])|87[15-8])\d{4}|(?:5(?:2[5-9]|4[3-689]|[57]\d|8[0-689]|9[0-8])|7(?:0[0-7]|3[013]))\d{5}',
        '52512345',
        [8],
        [],
    ];

    protected const PREMIUM_RATE = ['30\d{5}', '3012345', [7], []];

    protected const FIXED_LINE = [
        '(?:2(?:[0346-8]\d|1[0-8])|4(?:[013568]\d|2[0-24-8]|71|90)|54(?:[3-5]\d|71)|6\d\d|8(?:14|3[129]))\d{4}',
        '54480123',
        [7, 8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[2-46]|8[013]'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[57]'], null, null, false],
        ['(\d{5})(\d{5})', '$1 $2', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['802\d{7}|80[0-2]\d{4}', '8001234', [7, 10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['3(?:20|9\d)\d{4}', '3201234', [7], []];
    protected const PAGER = ['219\d{4}', '2190123', [7], []];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[57]|8\d\d)\d{7}|[2-468]\d{6})$)(?:(?:30\d{5})$(*MARK:4)|(?:802\d{7}|80[0-2]\d{4})$(*MARK:3)|(?:3(?:20|9\d)\d{4})$(*MARK:6)|(?:219\d{4})$(*MARK:8)|(?:(?:2(?:[0346-8]\d|1[0-8])|4(?:[013568]\d|2[0-24-8]|71|90)|54(?:[3-5]\d|71)|6\d\d|8(?:14|3[129]))\d{4})$(*MARK:0))/',
        8 => '/^(?=(?:(?:[57]|8\d\d)\d{7}|[2-468]\d{6})$)(?:(?=(?:(?:2(?:[0346-8]\d|1[0-8])|4(?:[013568]\d|2[0-24-8]|71|90)|54(?:[3-5]\d|71)|6\d\d|8(?:14|3[129]))\d{4})$)(?:5(?:4(?:2[1-389]|7[1-9])|87[15-8])\d{4}|(?:5(?:2[5-9]|4[3-689]|[57]\d|8[0-689]|9[0-8])|7(?:0[0-7]|3[013]))\d{5})$(*MARK:2)|(?:(?:2(?:[0346-8]\d|1[0-8])|4(?:[013568]\d|2[0-24-8]|71|90)|54(?:[3-5]\d|71)|6\d\d|8(?:14|3[129]))\d{4})$(*MARK:0)|(?:5(?:4(?:2[1-389]|7[1-9])|87[15-8])\d{4}|(?:5(?:2[5-9]|4[3-689]|[57]\d|8[0-689]|9[0-8])|7(?:0[0-7]|3[013]))\d{5})$(*MARK:1))/',
        10 => '/^(?=(?:(?:[57]|8\d\d)\d{7}|[2-468]\d{6})$)(?:(?:802\d{7}|80[0-2]\d{4})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-46]|8[013]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[57]))(?:(\d{4})(\d{4}))$(*MARK:1)|(?=(?:8))(?:(\d{5})(\d{5}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '0(?:0|[24-7]0|3[03])';
    protected ?string $preferredInternationalPrefix = '020';
}
