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
class PhoneNumberMetadata_AL extends PhoneMetadata
{
    protected const ID = 'AL';
    protected const COUNTRY_CODE = 355;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:700\d\d|900)\d{3}|8\d{5,7}|(?:[2-5]|6\d)\d{7}', null, [6, 7, 8, 9], [5]];
    protected const MOBILE = ['6(?:[78][2-9]|9\d)\d{6}', '672123456', [9], []];
    protected const PREMIUM_RATE = ['900[1-9]\d\d', '900123', [6], []];

    protected const FIXED_LINE = [
        '4505[0-2]\d{3}|(?:[2358][16-9]\d[2-9]|4410)\d{4}|(?:[2358][2-5][2-9]|4(?:[2-57-9][2-9]|6\d))\d{5}',
        '22345678',
        [8],
        [5, 6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3,4})', '$1 $2', ['80|9'], '0$1', null, false, '0$1 $2'],
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['4[2-6]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[2358][2-5]|4'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{5})', '$1 $2', ['[23578]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['6'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{4}', '8001234', [7], []];
    protected const SHARED_COST = ['808[1-9]\d\d', '808123', [6], []];
    protected const PERSONAL_NUMBER = ['700[2-9]\d{4}', '70021234', [8], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:700\d\d|900)\d{3}|8\d{5,7}|(?:[2-5]|6\d)\d{7})$)(?:(?:900[1-9]\d\d)$(*MARK:4)|(?:808[1-9]\d\d)$(*MARK:5))/',
        '/^(?=(?:(?:700\d\d|900)\d{3}|8\d{5,7}|(?:[2-5]|6\d)\d{7})$)(?:(?:800\d{4})$(*MARK:3))/',
        '/^(?=(?:(?:700\d\d|900)\d{3}|8\d{5,7}|(?:[2-5]|6\d)\d{7})$)(?:(?:700[2-9]\d{4})$(*MARK:7)|(?:4505[0-2]\d{3}|(?:[2358][16-9]\d[2-9]|4410)\d{4}|(?:[2358][2-5][2-9]|4(?:[2-57-9][2-9]|6\d))\d{5})$(*MARK:0))/',
        '/^(?=(?:(?:700\d\d|900)\d{3}|8\d{5,7}|(?:[2-5]|6\d)\d{7})$)(?:(?:6(?:[78][2-9]|9\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:80|9))(?:(\d{3})(\d{3,4}))$(*MARK:0)|(?=(?:4[2-6]))(?:(\d)(\d{3})(\d{4}))$(*MARK:1)|(?=(?:[2358][2-5]|4))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:[23578]))(?:(\d{3})(\d{5}))$(*MARK:3)|(?=(?:6))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
