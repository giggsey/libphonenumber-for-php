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
class PhoneNumberMetadata_EG extends PhoneMetadata
{
    protected const ID = 'EG';
    protected const COUNTRY_CODE = 20;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[189]\d{8,9}|[24-6]\d{8}|[135]\d{7}', null, [8, 9, 10], [6, 7]];
    protected const MOBILE = ['1[0-25]\d{8}', '1001234567', [10], []];
    protected const PREMIUM_RATE = ['900\d{7}', '9001234567', [10], []];

    protected const FIXED_LINE = [
        '13[23]\d{6}|(?:15|57)\d{6,7}|(?:2\d|3|4[05-8]|5[05]|6[24-689]|8[2468]|9[235-7])\d{7}',
        '234567890',
        [8, 9],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{7,8})', '$1 $2', ['[23]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{6,7})', '$1 $2', ['1[35]|[4-6]|8[2468]|9[235-7]'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{8})', '$1 $2', ['1'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[189]\d{8,9}|[24-6]\d{8}|[135]\d{7})$)(?:(?:13[23]\d{6}|(?:15|57)\d{6,7}|(?:2\d|3|4[05-8]|5[05]|6[24-689]|8[2468]|9[235-7])\d{7})$(*MARK:0))/',
        '/^(?=(?:[189]\d{8,9}|[24-6]\d{8}|[135]\d{7})$)(?:(?:13[23]\d{6}|(?:15|57)\d{6,7}|(?:2\d|3|4[05-8]|5[05]|6[24-689]|8[2468]|9[235-7])\d{7})$(*MARK:0))/',
        '/^(?=(?:[189]\d{8,9}|[24-6]\d{8}|[135]\d{7})$)(?:(?:900\d{7})$(*MARK:4)|(?:800\d{7})$(*MARK:3)|(?:1[0-25]\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[23]))(?:(\d)(\d{7,8}))$(*MARK:0)|(?=(?:1[35]|[4-6]|8[2468]|9[235-7]))(?:(\d{2})(\d{6,7}))$(*MARK:1)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:1))(?:(\d{2})(\d{8}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
