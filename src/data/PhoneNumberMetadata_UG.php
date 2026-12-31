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
class PhoneNumberMetadata_UG extends PhoneMetadata
{
    protected const ID = 'UG';
    protected const COUNTRY_CODE = 256;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['800\d{6}|(?:[29]0|[347]\d)\d{7}', null, [9], [5, 6, 7]];
    protected const MOBILE = ['7(?:28|34)0\d{5}|7(?:[014-8]\d|2[01467]|3[0-267]|9[0-589])\d{6}', '712345678', [], []];
    protected const PREMIUM_RATE = ['90[1-3]\d{6}', '901123456', [], []];

    protected const FIXED_LINE = [
        '20(?:(?:24[09]|30[67])\d|6(?:00[0-2]|30[0-4]))\d{3}|(?:20(?:[017]\d|2[5-9]|3[1-4]|5[0-4]|6[15-9])|[34]\d{3})\d{5}',
        '312345678',
        [],
        [5, 6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{5})', '$1 $2', ['202', '2024', '20240'], '0$1', null, false, '0$1 $2'],
        [
            '(\d{3})(\d{6})',
            '$1 $2',
            ['20[0-35-7]|4(?:6[45]|[7-9])|[7-9]', '20(?:[0135-7]|2[5-9])|4(?:6[45]|[7-9])|[7-9]'],
            '0$1',
            null,
            false,
            '0$1 $2',
        ],
        ['(\d{2})(\d{7})', '$1 $2', ['[2-4]'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800[1-3]\d{5}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:800\d{6}|(?:[29]0|[347]\d)\d{7})$)(?:(?:90[1-3]\d{6})$(*MARK:4)|(?:800[1-3]\d{5})$(*MARK:3)|(?=(?:20(?:(?:24[09]|30[67])\d|6(?:00[0-2]|30[0-4]))\d{3}|(?:20(?:[017]\d|2[5-9]|3[1-4]|5[0-4]|6[15-9])|[34]\d{3})\d{5})$)(?:7(?:28|34)0\d{5}|7(?:[014-8]\d|2[01467]|3[0-267]|9[0-589])\d{6})$(*MARK:2)|(?:20(?:(?:24[09]|30[67])\d|6(?:00[0-2]|30[0-4]))\d{3}|(?:20(?:[017]\d|2[5-9]|3[1-4]|5[0-4]|6[15-9])|[34]\d{3})\d{5})$(*MARK:0)|(?:7(?:28|34)0\d{5}|7(?:[014-8]\d|2[01467]|3[0-267]|9[0-589])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:20240))(?:(\d{4})(\d{5}))$(*MARK:0)|(?=(?:20(?:[0135-7]|2[5-9])|4(?:6[45]|[7-9])|[7-9]))(?:(\d{3})(\d{6}))$(*MARK:1)|(?=(?:[2-4]))(?:(\d{2})(\d{7}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00[057]';
}
