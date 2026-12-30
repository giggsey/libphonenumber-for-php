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
class PhoneNumberMetadata_AE extends PhoneMetadata
{
    protected const ID = 'AE';
    protected const COUNTRY_CODE = 971;
    protected const NATIONAL_PREFIX = '0';

    protected const GENERAL_DESC = [
        '(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7}',
        null,
        [5, 6, 7, 8, 9, 10, 11, 12],
        [],
    ];

    protected const MOBILE = ['5[02-68]\d{7}', '501234567', [9], []];
    protected const PREMIUM_RATE = ['900[02]\d{5}', '900234567', [9], []];
    protected const FIXED_LINE = ['[2-4679][2-8]\d{6}', '22345678', [8], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2,9})', '$1 $2', ['60|8'], null, null, false],
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['[236]|[479][2-8]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d)(\d{5})', '$1 $2 $3', ['[479]'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['5'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['400\d{6}|800\d{2,9}', '800123456', [], []];
    protected const SHARED_COST = ['700[05]\d{5}', '700012345', [9], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['600[25]\d{5}', '600212345', [9], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3)|(?:[2-4679][2-8]\d{6})$(*MARK:0))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:900[02]\d{5})$(*MARK:4)|(?:400\d{6}|800\d{2,9})$(*MARK:3)|(?:700[05]\d{5})$(*MARK:5)|(?:600[25]\d{5})$(*MARK:9)|(?:5[02-68]\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
        '/^(?=(?:(?:[4-7]\d|9[0-689])\d{7}|800\d{2,9}|[2-4679]\d{7})$)(?:(?:400\d{6}|800\d{2,9})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:60|8))(?:(\d{3})(\d{2,9}))$(*MARK:0)|(?=(?:[236]|[479][2-8]))(?:(\d)(\d{3})(\d{4}))$(*MARK:1)|(?=(?:[479]))(?:(\d{3})(\d)(\d{5}))$(*MARK:2)|(?=(?:5))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
