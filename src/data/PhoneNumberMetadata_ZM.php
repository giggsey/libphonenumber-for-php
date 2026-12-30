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
class PhoneNumberMetadata_ZM extends PhoneMetadata
{
    protected const ID = 'ZM';
    protected const COUNTRY_CODE = 260;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['800\d{6}|(?:21|[579]\d|63)\d{7}', null, [9], [6]];
    protected const MOBILE = ['(?:[59][5-8]|7[5-9])\d{7}', '955123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['21[1-8]\d{6}', '211234567', [], [6]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})', '$1 $2', ['[1-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[28]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{7})', '$1 $2', ['[579]'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['63\d{7}', '630123456', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[28]'], '0$1', null, false],
        ['(\d{2})(\d{7})', '$1 $2', ['[579]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:800\d{6}|(?:21|[579]\d|63)\d{7})$)(?:(?:800\d{6})$(*MARK:3)|(?:63\d{7})$(*MARK:6)|(?=(?:21[1-8]\d{6})$)(?:(?:[59][5-8]|7[5-9])\d{7})$(*MARK:2)|(?:21[1-8]\d{6})$(*MARK:0)|(?:(?:[59][5-8]|7[5-9])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1-9]))(?:(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[28]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[579]))(?:(\d{2})(\d{7}))$(*MARK:2))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[28]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[579]))(?:(\d{2})(\d{7}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
