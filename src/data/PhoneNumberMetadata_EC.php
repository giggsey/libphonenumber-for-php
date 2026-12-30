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
class PhoneNumberMetadata_EC extends PhoneMetadata
{
    protected const ID = 'EC';
    protected const COUNTRY_CODE = 593;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['1\d{9,10}|(?:[2-7]|9\d)\d{7}', null, [8, 9, 10, 11], [7]];
    protected const MOBILE = ['964[0-2]\d{5}|9(?:3[0-29]|[57][89]|6[0-36-9]|[89]\d)\d{6}', '991234567', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[2-7][2-7]\d{6}', '22123456', [8], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1-$2', ['[2-7]'], null, null, false],
        ['(\d)(\d{3})(\d{4})', '$1 $2-$3', ['[2-7]'], '(0$1)', null, false, '(0$1) $2-$3'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['9'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{3})(\d{3,4})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['1800\d{7}|1[78]00\d{6}', '18001234567', [10, 11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['[2-7]890\d{4}', '28901234', [8], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1-$2-$3', ['[2-7]'], null, null, null],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['9'], '0$1', null, false],
        ['(\d{4})(\d{3})(\d{3,4})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:1\d{9,10}|(?:[2-7]|9\d)\d{7})$)(?:(?:[2-7]890\d{4})$(*MARK:6)|(?:[2-7][2-7]\d{6})$(*MARK:0))/',
        '/^(?=(?:1\d{9,10}|(?:[2-7]|9\d)\d{7})$)(?:(?:964[0-2]\d{5}|9(?:3[0-29]|[57][89]|6[0-36-9]|[89]\d)\d{6})$(*MARK:1))/',
        '/^(?=(?:1\d{9,10}|(?:[2-7]|9\d)\d{7})$)(?:(?:1800\d{7}|1[78]00\d{6})$(*MARK:3))/',
        '/^(?=(?:1\d{9,10}|(?:[2-7]|9\d)\d{7})$)(?:(?:1800\d{7}|1[78]00\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-7]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[2-7]))(?:(\d)(\d{3})(\d{4}))$(*MARK:1)|(?=(?:9))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:1))(?:(\d{4})(\d{3})(\d{3,4}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-7]))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:9))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:1))(?:(\d{4})(\d{3})(\d{3,4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
