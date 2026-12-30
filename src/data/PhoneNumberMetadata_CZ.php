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
class PhoneNumberMetadata_CZ extends PhoneMetadata
{
    protected const ID = 'CZ';
    protected const COUNTRY_CODE = 420;
    protected const GENERAL_DESC = ['(?:[2-578]\d|60)\d{7}|9\d{8,11}', null, [9, 10, 11, 12], []];
    protected const MOBILE = ['7060\d{5}|(?:60[1-8]|7(?:0[2-5]|19|[2379]\d))\d{6}', '601123456', [9], []];
    protected const PREMIUM_RATE = ['9(?:0[05689]|76)\d{6}', '900123456', [9], []];
    protected const FIXED_LINE = ['(?:2\d|3[1257-9]|4[16-9]|5[13-9])\d{7}', '212345678', [9], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[2-8]|9[015-7]'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})(\d{2})', '$1 $2 $3 $4', ['96'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})(\d{3})', '$1 $2 $3 $4', ['9'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})(\d{3})', '$1 $2 $3 $4', ['9'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = ['8[134]\d{7}', '811234567', [9], []];
    protected const PERSONAL_NUMBER = ['70[01]\d{6}', '700123456', [9], []];
    protected const VOIP = ['9[17]0\d{6}', '910123456', [9], []];
    protected const PAGER = [];
    protected const UAN = ['9(?:5\d|7[2-4])\d{6}', '972123456', [9], []];
    protected const VOICEMAIL = ['9(?:3\d{9}|6\d{7,10})', '93123456789', [], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:[2-578]\d|60)\d{7}|9\d{8,11})$)(?:(?:9(?:0[05689]|76)\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:8[134]\d{7})$(*MARK:5)|(?:9[17]0\d{6})$(*MARK:6)|(?:70[01]\d{6})$(*MARK:7)|(?:9(?:5\d|7[2-4])\d{6})$(*MARK:9)|(?:9(?:3\d{9}|6\d{7,10}))$(*MARK:28)|(?=(?:(?:2\d|3[1257-9]|4[16-9]|5[13-9])\d{7})$)(?:7060\d{5}|(?:60[1-8]|7(?:0[2-5]|19|[2379]\d))\d{6})$(*MARK:2)|(?:(?:2\d|3[1257-9]|4[16-9]|5[13-9])\d{7})$(*MARK:0)|(?:7060\d{5}|(?:60[1-8]|7(?:0[2-5]|19|[2379]\d))\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[2-578]\d|60)\d{7}|9\d{8,11})$)(?:(?:9(?:3\d{9}|6\d{7,10}))$(*MARK:28))/',
        '/^(?=(?:(?:[2-578]\d|60)\d{7}|9\d{8,11})$)(?:(?:9(?:3\d{9}|6\d{7,10}))$(*MARK:28))/',
        '/^(?=(?:(?:[2-578]\d|60)\d{7}|9\d{8,11})$)(?:(?:9(?:3\d{9}|6\d{7,10}))$(*MARK:28))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-8]|9[015-7]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:96))(?:(\d{2})(\d{3})(\d{3})(\d{2}))$(*MARK:1)|(?=(?:9))(?:(\d{2})(\d{3})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:9))(?:(\d{3})(\d{3})(\d{3})(\d{3}))$(*MARK:3))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
