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
class PhoneNumberMetadata_AZ extends PhoneMetadata
{
    protected const ID = 'AZ';
    protected const COUNTRY_CODE = 994;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['365\d{6}|(?:[124579]\d|60|88)\d{7}', null, [9], [7]];
    protected const MOBILE = ['36554\d{4}|(?:[16]0|4[04]|5[015]|7[07]|99)\d{7}', '401234567', [], []];
    protected const PREMIUM_RATE = ['900200\d{3}', '900200123', [], []];

    protected const FIXED_LINE = [
        '(?:2[12]428|3655[02])\d{4}|(?:2(?:22[0-79]|63[0-28])|3654)\d{5}|(?:(?:1[28]|46)\d|2(?:[014-6]2|[23]3))\d{6}',
        '123123456',
        [],
        [7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})', '$1 $2 $3', ['[1-9]'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['90'], '0$1', null, false, '0$1 $2 $3 $4'],
        [
            '(\d{2})(\d{3})(\d{2})(\d{2})',
            '$1 $2 $3 $4',
            ['1[28]|2|365|46', '1[28]|2|365[45]|46', '1[28]|2|365(?:4|5[02])|46'],
            '(0$1)',
            null,
            false,
            '(0$1) $2 $3 $4',
        ],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[13-9]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['88\d{7}', '881234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['90'], '0$1', null, false],
        [
            '(\d{2})(\d{3})(\d{2})(\d{2})',
            '$1 $2 $3 $4',
            ['1[28]|2|365|46', '1[28]|2|365[45]|46', '1[28]|2|365(?:4|5[02])|46'],
            '(0$1)',
            null,
            false,
        ],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[13-9]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:365\d{6}|(?:[124579]\d|60|88)\d{7})$)(?:(?:900200\d{3})$(*MARK:4)|(?:88\d{7})$(*MARK:3)|(?=(?:(?:2[12]428|3655[02])\d{4}|(?:2(?:22[0-79]|63[0-28])|3654)\d{5}|(?:(?:1[28]|46)\d|2(?:[014-6]2|[23]3))\d{6})$)(?:36554\d{4}|(?:[16]0|4[04]|5[015]|7[07]|99)\d{7})$(*MARK:2)|(?:(?:2[12]428|3655[02])\d{4}|(?:2(?:22[0-79]|63[0-28])|3654)\d{5}|(?:(?:1[28]|46)\d|2(?:[014-6]2|[23]3))\d{6})$(*MARK:0)|(?:36554\d{4}|(?:[16]0|4[04]|5[015]|7[07]|99)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1-9]))(?:(\d{3})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:90))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:1[28]|2|365(?:4|5[02])|46))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:2)|(?=(?:[13-9]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:90))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:1[28]|2|365(?:4|5[02])|46))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[13-9]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
