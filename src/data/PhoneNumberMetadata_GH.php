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
class PhoneNumberMetadata_GH extends PhoneMetadata
{
    protected const ID = 'GH';
    protected const COUNTRY_CODE = 233;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[235]\d{8}|800\d{5,6}', null, [8, 9], [7]];
    protected const MOBILE = ['(?:2(?:[0346-9]\d|5[67])|5(?:[03-7]\d|9[1-9]))\d{6}', '231234567', [9], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '3(?:181[0-5]|285[0-7]|3810)\d{4}|3(?:0(?:[237-9]\d|60)|[167](?:2[0-6]|7\d|80)|2(?:2[0-5]|7\d|8[0-4])|3(?:2[0-3]|7\d|80)|4(?:2[013-9]|3[01]|7\d|80)|5(?:2[0-7]|7\d|80)|8(?:2[0-2]|7\d|80)|9(?:[28]0|7\d))\d{5}',
        '302345678',
        [9],
        [7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[236-9]'], null, null, false],
        ['(\d{3})(\d{5})', '$1 $2', ['8'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[2358]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{5,6}', '80012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['800\d{5,6}', null, [], []];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{5})', '$1 $2', ['8'], '0$1', null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[2358]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[235]\d{8}|800\d{5,6})$)(?:(?:800\d{5,6})$(*MARK:3))/',
        '/^(?=(?:[235]\d{8}|800\d{5,6})$)(?:(?:800\d{5,6})$(*MARK:3)|(?=(?:3(?:181[0-5]|285[0-7]|3810)\d{4}|3(?:0(?:[237-9]\d|60)|[167](?:2[0-6]|7\d|80)|2(?:2[0-5]|7\d|8[0-4])|3(?:2[0-3]|7\d|80)|4(?:2[013-9]|3[01]|7\d|80)|5(?:2[0-7]|7\d|80)|8(?:2[0-2]|7\d|80)|9(?:[28]0|7\d))\d{5})$)(?:(?:2(?:[0346-9]\d|5[67])|5(?:[03-7]\d|9[1-9]))\d{6})$(*MARK:2)|(?:3(?:181[0-5]|285[0-7]|3810)\d{4}|3(?:0(?:[237-9]\d|60)|[167](?:2[0-6]|7\d|80)|2(?:2[0-5]|7\d|8[0-4])|3(?:2[0-3]|7\d|80)|4(?:2[013-9]|3[01]|7\d|80)|5(?:2[0-7]|7\d|80)|8(?:2[0-2]|7\d|80)|9(?:[28]0|7\d))\d{5})$(*MARK:0)|(?:(?:2(?:[0346-9]\d|5[67])|5(?:[03-7]\d|9[1-9]))\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[236-9]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{5}))$(*MARK:1)|(?=(?:[2358]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8))(?:(\d{3})(\d{5}))$(*MARK:0)|(?=(?:[2358]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
