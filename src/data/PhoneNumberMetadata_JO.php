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
class PhoneNumberMetadata_JO extends PhoneMetadata
{
    protected const ID = 'JO';
    protected const COUNTRY_CODE = 962;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:(?:[2689]|7\d)\d|32|427|53)\d{6}', null, [8, 9], []];
    protected const MOBILE = ['(?:427|7(?:11|[29]\d|[78][0-25-9]))\d{6}', '790123456', [9], []];
    protected const PREMIUM_RATE = ['9\d{7}', '90012345', [8], []];

    protected const FIXED_LINE = [
        '87(?:000|90[01])\d{3}|(?:2(?:6(?:2[0-35-9]|3[0-578]|4[24-7]|5[0-24-8]|[6-8][023]|9[0-3])|7(?:0[1-79]|10|2[014-7]|3[0-689]|4[019]|5[0-3578]))|32(?:0[1-69]|1[1-35-7]|2[024-7]|3\d|4[0-3]|[5-7][023])|53(?:0[0-3]|[13][023]|2[0-59]|49|5[0-35-9]|6[15]|7[45]|8[1-6]|9[0-36-9])|6(?:2(?:[05]0|22)|3(?:00|33)|4(?:0[0-25]|1[2-7]|2[0569]|[38][07-9]|4[025689]|6[0-589]|7\d|9[0-2])|5(?:[01][056]|2[034]|3[0-57-9]|4[178]|5[0-69]|6[0-35-9]|7[1-379]|8[0-68]|9[0239]))|87(?:20|7[078]|99))\d{4}',
        '62001234',
        [8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['[2356]|87'], '(0$1)', null, false, '(0$1) $2 $3'],
        ['(\d{3})(\d{5,6})', '$1 $2', ['[89]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{7})', '$1 $2', ['70'], '0$1', null, false, '0$1 $2'],
        ['(\d)(\d{4})(\d{4})', '$1 $2 $3', ['[47]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['80\d{6}', '80012345', [8], []];
    protected const SHARED_COST = ['85\d{6}', '85012345', [8], []];
    protected const PERSONAL_NUMBER = ['70\d{7}', '700123456', [9], []];
    protected const VOIP = [];
    protected const PAGER = ['74(?:66|77)\d{5}', '746612345', [9], []];
    protected const UAN = ['8(?:10|8\d)\d{5}', '88101234', [8], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:(?:[2689]|7\d)\d|32|427|53)\d{6})$)(?:(?:9\d{7})$(*MARK:4)|(?:80\d{6})$(*MARK:3)|(?:85\d{6})$(*MARK:5)|(?:8(?:10|8\d)\d{5})$(*MARK:9)|(?:87(?:000|90[01])\d{3}|(?:2(?:6(?:2[0-35-9]|3[0-578]|4[24-7]|5[0-24-8]|[6-8][023]|9[0-3])|7(?:0[1-79]|10|2[014-7]|3[0-689]|4[019]|5[0-3578]))|32(?:0[1-69]|1[1-35-7]|2[024-7]|3\d|4[0-3]|[5-7][023])|53(?:0[0-3]|[13][023]|2[0-59]|49|5[0-35-9]|6[15]|7[45]|8[1-6]|9[0-36-9])|6(?:2(?:[05]0|22)|3(?:00|33)|4(?:0[0-25]|1[2-7]|2[0569]|[38][07-9]|4[025689]|6[0-589]|7\d|9[0-2])|5(?:[01][056]|2[034]|3[0-57-9]|4[178]|5[0-69]|6[0-35-9]|7[1-379]|8[0-68]|9[0239]))|87(?:20|7[078]|99))\d{4})$(*MARK:0))/',
        '/^(?=(?:(?:(?:[2689]|7\d)\d|32|427|53)\d{6})$)(?:(?:70\d{7})$(*MARK:7)|(?:74(?:66|77)\d{5})$(*MARK:8)|(?:(?:427|7(?:11|[29]\d|[78][0-25-9]))\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2356]|87))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[89]))(?:(\d{3})(\d{5,6}))$(*MARK:1)|(?=(?:70))(?:(\d{2})(\d{7}))$(*MARK:2)|(?=(?:[47]))(?:(\d)(\d{4})(\d{4}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
