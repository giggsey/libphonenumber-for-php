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
class PhoneNumberMetadata_HR extends PhoneMetadata
{
    protected const ID = 'HR';
    protected const COUNTRY_CODE = 385;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[2-69]\d{8}|80\d{5,7}|[1-79]\d{7}|6\d{6}', null, [7, 8, 9], [6]];

    protected const MOBILE = [
        '9(?:(?:0[1-9]|[12589]\d)\d\d|7(?:[0679]\d\d|5(?:[01]\d|44|55|77|9[5-79])))\d{4}|98\d{6}',
        '921234567',
        [8, 9],
        [],
    ];

    protected const PREMIUM_RATE = ['6[01459]\d{6}|6[01]\d{5}', '6001234', [7, 8], []];
    protected const FIXED_LINE = ['1\d{7}|(?:2[0-3]|3[1-5]|4[02-47-9]|5[1-3])\d{6,7}', '12345678', [8, 9], [6, 7]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{3})', '$1 $2 $3', ['6[01]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{2})(\d{2,3})', '$1 $2 $3', ['8'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d)(\d{4})(\d{3})', '$1 $2 $3', ['1'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['6|7[245]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['9'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[2-57]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['8'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['80\d{5,7}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['7[45]\d{6}', '74123456', [8], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['62\d{6,7}|72\d{6}', '62123456', [8, 9], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[2-69]\d{8}|80\d{5,7}|[1-79]\d{7}|6\d{6})$)(?:(?:6[01459]\d{6}|6[01]\d{5})$(*MARK:4)|(?:80\d{5,7})$(*MARK:3))/',
        '/^(?=(?:[2-69]\d{8}|80\d{5,7}|[1-79]\d{7}|6\d{6})$)(?:(?:6[01459]\d{6}|6[01]\d{5})$(*MARK:4)|(?:80\d{5,7})$(*MARK:3)|(?:7[45]\d{6})$(*MARK:7)|(?:62\d{6,7}|72\d{6})$(*MARK:9)|(?=(?:1\d{7}|(?:2[0-3]|3[1-5]|4[02-47-9]|5[1-3])\d{6,7})$)(?:9(?:(?:0[1-9]|[12589]\d)\d\d|7(?:[0679]\d\d|5(?:[01]\d|44|55|77|9[5-79])))\d{4}|98\d{6})$(*MARK:2)|(?:1\d{7}|(?:2[0-3]|3[1-5]|4[02-47-9]|5[1-3])\d{6,7})$(*MARK:0)|(?:9(?:(?:0[1-9]|[12589]\d)\d\d|7(?:[0679]\d\d|5(?:[01]\d|44|55|77|9[5-79])))\d{4}|98\d{6})$(*MARK:1))/',
        '/^(?=(?:[2-69]\d{8}|80\d{5,7}|[1-79]\d{7}|6\d{6})$)(?:(?:80\d{5,7})$(*MARK:3)|(?:62\d{6,7}|72\d{6})$(*MARK:9)|(?=(?:1\d{7}|(?:2[0-3]|3[1-5]|4[02-47-9]|5[1-3])\d{6,7})$)(?:9(?:(?:0[1-9]|[12589]\d)\d\d|7(?:[0679]\d\d|5(?:[01]\d|44|55|77|9[5-79])))\d{4}|98\d{6})$(*MARK:2)|(?:1\d{7}|(?:2[0-3]|3[1-5]|4[02-47-9]|5[1-3])\d{6,7})$(*MARK:0)|(?:9(?:(?:0[1-9]|[12589]\d)\d\d|7(?:[0679]\d\d|5(?:[01]\d|44|55|77|9[5-79])))\d{4}|98\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:6[01]))(?:(\d{2})(\d{2})(\d{3}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2,3}))$(*MARK:1)|(?=(?:1))(?:(\d)(\d{4})(\d{3}))$(*MARK:2)|(?=(?:6|7[245]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:3)|(?=(?:9))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:4)|(?=(?:[2-57]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:5)|(?=(?:8))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:6))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
