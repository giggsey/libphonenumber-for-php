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
class PhoneNumberMetadata_LR extends PhoneMetadata
{
    protected const ID = 'LR';
    protected const COUNTRY_CODE = 231;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[2457]\d|33|88)\d{7}|(?:2\d|[4-6])\d{6}', null, [7, 8, 9], []];

    protected const MOBILE = [
        '(?:(?:(?:22|33)0|555|7(?:6[01]|7\d)|88\d)\d|4(?:240|[67]))\d{5}|[56]\d{6}',
        '770123456',
        [7, 9],
        [],
    ];

    protected const PREMIUM_RATE = ['332(?:02|[34]\d)\d{4}', '332021234', [9], []];
    protected const FIXED_LINE = ['2\d{7}', '21234567', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['4[67]|[56]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['2'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[2-578]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[2457]\d|33|88)\d{7}|(?:2\d|[4-6])\d{6})$)(?:(?:(?:(?:(?:22|33)0|555|7(?:6[01]|7\d)|88\d)\d|4(?:240|[67]))\d{5}|[56]\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[2457]\d|33|88)\d{7}|(?:2\d|[4-6])\d{6})$)(?:(?:2\d{7})$(*MARK:0))/',
        '/^(?=(?:(?:[2457]\d|33|88)\d{7}|(?:2\d|[4-6])\d{6})$)(?:(?:332(?:02|[34]\d)\d{4})$(*MARK:4)|(?:(?:(?:(?:22|33)0|555|7(?:6[01]|7\d)|88\d)\d|4(?:240|[67]))\d{5}|[56]\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:4[67]|[56]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0)|(?=(?:2))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[2-578]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
