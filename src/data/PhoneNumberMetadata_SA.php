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
class PhoneNumberMetadata_SA extends PhoneMetadata
{
    protected const ID = 'SA';
    protected const COUNTRY_CODE = 966;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[15]\d|800|92)\d{7}', null, [9, 10], [7]];
    protected const MOBILE = ['579[0-8]\d{5}|5(?:[013-689]\d|7[0-8])\d{6}', '512345678', [9], []];
    protected const PREMIUM_RATE = ['925\d{6}', '925012345', [9], []];
    protected const FIXED_LINE = ['1(?:1\d|2[24-8]|3[35-8]|4[3-68]|6[2-5]|7[235-7])\d{6}', '112345678', [9], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{5})', '$1 $2', ['9'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['1'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['5'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = ['920\d{6}', '920012345', [9], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:[15]\d|800|92)\d{7})$)(?:(?:925\d{6})$(*MARK:4)|(?:920\d{6})$(*MARK:5)|(?=(?:1(?:1\d|2[24-8]|3[35-8]|4[3-68]|6[2-5]|7[235-7])\d{6})$)(?:579[0-8]\d{5}|5(?:[013-689]\d|7[0-8])\d{6})$(*MARK:2)|(?:1(?:1\d|2[24-8]|3[35-8]|4[3-68]|6[2-5]|7[235-7])\d{6})$(*MARK:0)|(?:579[0-8]\d{5}|5(?:[013-689]\d|7[0-8])\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[15]\d|800|92)\d{7})$)(?:(?:800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:9))(?:(\d{4})(\d{5}))$(*MARK:0)|(?=(?:1))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:5))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:8))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
