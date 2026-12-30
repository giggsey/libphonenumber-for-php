<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_NZ extends PhoneMetadata
{
    protected const ID = 'NZ';
    protected const COUNTRY_CODE = 64;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[289]\d{7,9}|[3-7]\d{7}', null, [7, 8, 9, 10], []];

    protected const MOBILE = [
        '2(?:[027]\d{7}|9\d{6,7}|1(?:0\d{5,7}|[12]\d{5,6}|[3-9]\d{5})|4[1-9]\d{6}|8\d{7,8})',
        '201234567',
        [8, 9, 10],
        [],
    ];

    protected const PREMIUM_RATE = ['900\d{6,7}', '9001234567', [9, 10], []];
    protected const FIXED_LINE = ['24099\d{3}|(?:3[2-79]|[479][2-689]|6[235-9])\d{6}', '24099123', [7, 8], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1-$2 $3', ['24|[34679]'], '0$1', null, false, '0$1-$2 $3'],
        ['(\d)(\d{3})(\d{3,5})', '$1-$2 $3', ['2[179]'], '0$1', null, false, '0$1-$2 $3'],
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{6,7}', '8001234567', [9, 10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[289]\d{7,9}|[3-7]\d{7})$)(?:(?:24099\d{3}|(?:3[2-79]|[479][2-689]|6[235-9])\d{6})$(*MARK:0))/',
        '/^(?=(?:[289]\d{7,9}|[3-7]\d{7})$)(?:(?=(?:24099\d{3}|(?:3[2-79]|[479][2-689]|6[235-9])\d{6})$)(?:2(?:[027]\d{7}|9\d{6,7}|1(?:0\d{5,7}|[12]\d{5,6}|[3-9]\d{5})|4[1-9]\d{6}|8\d{7,8}))$(*MARK:2)|(?:24099\d{3}|(?:3[2-79]|[479][2-689]|6[235-9])\d{6})$(*MARK:0)|(?:2(?:[027]\d{7}|9\d{6,7}|1(?:0\d{5,7}|[12]\d{5,6}|[3-9]\d{5})|4[1-9]\d{6}|8\d{7,8}))$(*MARK:1))/',
        '/^(?=(?:[289]\d{7,9}|[3-7]\d{7})$)(?:(?:900\d{6,7})$(*MARK:4)|(?:800\d{6,7})$(*MARK:3)|(?:2(?:[027]\d{7}|9\d{6,7}|1(?:0\d{5,7}|[12]\d{5,6}|[3-9]\d{5})|4[1-9]\d{6}|8\d{7,8}))$(*MARK:1))/',
        '/^(?=(?:[289]\d{7,9}|[3-7]\d{7})$)(?:(?:900\d{6,7})$(*MARK:4)|(?:800\d{6,7})$(*MARK:3)|(?:2(?:[027]\d{7}|9\d{6,7}|1(?:0\d{5,7}|[12]\d{5,6}|[3-9]\d{5})|4[1-9]\d{6}|8\d{7,8}))$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:24|[34679]))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:2[179]))(?:(\d)(\d{3})(\d{3,5}))$(*MARK:1)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
