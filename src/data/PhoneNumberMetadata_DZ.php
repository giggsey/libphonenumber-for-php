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
class PhoneNumberMetadata_DZ extends PhoneMetadata
{
    protected const ID = 'DZ';
    protected const COUNTRY_CODE = 213;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[1-4]|[5-79]\d|80)\d{7}', null, [8, 9], []];
    protected const MOBILE = ['5(?:4[0-29]|6[0-5])\d{6}|(?:55|6\d|7[7-9])\d{7}', '551234567', [9], []];
    protected const PREMIUM_RATE = ['80[3-689]1\d{5}', '808123456', [9], []];
    protected const FIXED_LINE = ['(?:[1-4]\d\d|9619)\d{5}', '12345678', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[1-4]'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['9'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[5-8]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = ['80[12]1\d{5}', '801123456', [9], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['98[23]\d{6}', '983123456', [9], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[1-4]|[5-79]\d|80)\d{7})$)(?:(?:(?:[1-4]\d\d|9619)\d{5})$(*MARK:0))/',
        '/^(?=(?:(?:[1-4]|[5-79]\d|80)\d{7})$)(?:(?:80[3-689]1\d{5})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:80[12]1\d{5})$(*MARK:5)|(?:98[23]\d{6})$(*MARK:6)|(?=(?:(?:[1-4]\d\d|9619)\d{5})$)(?:5(?:4[0-29]|6[0-5])\d{6}|(?:55|6\d|7[7-9])\d{7})$(*MARK:2)|(?:(?:[1-4]\d\d|9619)\d{5})$(*MARK:0)|(?:5(?:4[0-29]|6[0-5])\d{6}|(?:55|6\d|7[7-9])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1-4]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:9))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[5-8]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
