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
class PhoneNumberMetadata_BE extends PhoneMetadata
{
    protected const ID = 'BE';
    protected const COUNTRY_CODE = 32;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['4\d{8}|[1-9]\d{7}', null, [8, 9], []];
    protected const MOBILE = ['4[5-9]\d{7}', '450001234', [9], []];
    protected const PREMIUM_RATE = ['(?:70(?:2[0-57]|3[04-7]|44|6[04-69]|7[0579])|90\d\d)\d{4}', '90012345', [8], []];

    protected const FIXED_LINE = [
        '80[2-8]\d{5}|(?:1[0-69]|[23][2-8]|4[23]|5\d|6[013-57-9]|71|8[1-79]|9[2-4])\d{6}',
        '12345678',
        [8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{3})', '$1 $2 $3', ['(?:80|9)0'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d)(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[239]|4[23]'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[15-8]'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['4'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800[1-9]\d{4}', '80012345', [8], []];
    protected const SHARED_COST = ['7879\d{4}', '78791234', [8], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['78(?:0[578]|1[014-8]|2[25]|3[15-8]|48|5[05]|60|7[06-8]|9\d)\d{4}', '78102345', [8], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:4\d{8}|[1-9]\d{7})$)(?:(?:(?:70(?:2[0-57]|3[04-7]|44|6[04-69]|7[0579])|90\d\d)\d{4})$(*MARK:4)|(?:800[1-9]\d{4})$(*MARK:3)|(?:7879\d{4})$(*MARK:5)|(?:78(?:0[578]|1[014-8]|2[25]|3[15-8]|48|5[05]|60|7[06-8]|9\d)\d{4})$(*MARK:9)|(?:80[2-8]\d{5}|(?:1[0-69]|[23][2-8]|4[23]|5\d|6[013-57-9]|71|8[1-79]|9[2-4])\d{6})$(*MARK:0))/',
        '/^(?=(?:4\d{8}|[1-9]\d{7})$)(?:(?:4[5-9]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:(?:80|9)0))(?:(\d{3})(\d{2})(\d{3}))$(*MARK:0)|(?=(?:[239]|4[23]))(?:(\d)(\d{3})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[15-8]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:2)|(?=(?:4))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
