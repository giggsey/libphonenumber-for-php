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
class PhoneNumberMetadata_FR extends PhoneMetadata
{
    protected const ID = 'FR';
    protected const COUNTRY_CODE = 33;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-9]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:6(?:[0-24-8]\d|3[0-8]|9[589])|7[3-9]\d)\d{6}', '612345678', [], []];

    protected const PREMIUM_RATE = [
        '836(?:0[0-36-9]|[1-9]\d)\d{4}|8(?:1[2-9]|2[2-47-9]|3[0-57-9]|[569]\d|8[0-35-9])\d{6}',
        '891123456',
        [],
        [],
    ];

    protected const FIXED_LINE = [
        '(?:26[013-9]|59[1-35-9])\d{6}|(?:[13]\d|2[0-57-9]|4[1-9]|5[0-8])\d{7}',
        '123456789',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})', '$1', ['10'], null, null, false],
        ['(\d{3})(\d{3})', '$1 $2', ['1'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], '0 $1', null, false, '0 $1 $2 $3 $4'],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[1-79]'], '0$1', null, false, '0$1 $2 $3 $4 $5'],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '801234567', [], []];
    protected const SHARED_COST = ['8(?:1[01]|2[0156]|4[024]|84)\d{6}', '884012345', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9\d{8}', '912345678', [], []];
    protected const PAGER = [];
    protected const UAN = ['80[6-9]\d{6}', '806123456', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], '0 $1', null, false],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[1-79]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[1-9]\d{8})$)(?:(?:836(?:0[0-36-9]|[1-9]\d)\d{4}|8(?:1[2-9]|2[2-47-9]|3[0-57-9]|[569]\d|8[0-35-9])\d{6})$(*MARK:4)|(?:80[0-5]\d{6})$(*MARK:3)|(?:8(?:1[01]|2[0156]|4[024]|84)\d{6})$(*MARK:5)|(?:9\d{8})$(*MARK:6)|(?:80[6-9]\d{6})$(*MARK:9)|(?=(?:(?:26[013-9]|59[1-35-9])\d{6}|(?:[13]\d|2[0-57-9]|4[1-9]|5[0-8])\d{7})$)(?:(?:6(?:[0-24-8]\d|3[0-8]|9[589])|7[3-9]\d)\d{6})$(*MARK:2)|(?:(?:26[013-9]|59[1-35-9])\d{6}|(?:[13]\d|2[0-57-9]|4[1-9]|5[0-8])\d{7})$(*MARK:0)|(?:(?:6(?:[0-24-8]\d|3[0-8]|9[589])|7[3-9]\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:10))(?:(\d{4}))$(*MARK:0)|(?=(?:1))(?:(\d{3})(\d{3}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:2)|(?=(?:[1-79]))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[1-79]))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
