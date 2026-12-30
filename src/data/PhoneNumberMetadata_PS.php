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
class PhoneNumberMetadata_PS extends PhoneMetadata
{
    protected const ID = 'PS';
    protected const COUNTRY_CODE = 970;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[2489]2\d{6}|(?:1\d|5)\d{8}', null, [8, 9, 10], [7]];
    protected const MOBILE = ['5[69]\d{7}', '599123456', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:22[2-47-9]|42[45]|82[014-68]|92[3569])\d{5}', '22234567', [8], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['[2489]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['5'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['1800\d{6}', '1800123456', [10], []];
    protected const SHARED_COST = ['1700\d{6}', '1700123456', [10], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[2489]2\d{6}|(?:1\d|5)\d{8})$)(?:(?:(?:22[2-47-9]|42[45]|82[014-68]|92[3569])\d{5})$(*MARK:0))/',
        '/^(?=(?:[2489]2\d{6}|(?:1\d|5)\d{8})$)(?:(?:5[69]\d{7})$(*MARK:1))/',
        '/^(?=(?:[2489]2\d{6}|(?:1\d|5)\d{8})$)(?:(?:1800\d{6})$(*MARK:3)|(?:1700\d{6})$(*MARK:5))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2489]))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:5))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:1))(?:(\d{4})(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
