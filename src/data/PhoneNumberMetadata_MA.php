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
class PhoneNumberMetadata_MA extends PhoneMetadata
{
    protected const ID = 'MA';
    protected const COUNTRY_CODE = 212;
    protected const LEADING_DIGITS = '[5-8]';
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[5-8]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6}', '650123456', [], []];
    protected const PREMIUM_RATE = ['89\d{7}', '891234567', [], []];

    protected const FIXED_LINE = [
        '5(?:(?:18|4[0679]|5[03])\d|2(?:[0-25-79]\d|3[1-578]|4[02-46-8]|8[0235-9])|3(?:[0-47]\d|5[02-9]|6[02-8]|8[014-9]|9[3-9]))\d{5}',
        '520123456',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{5})', '$1-$2', ['892'], '0$1', null, false, '0$1-$2'],
        ['(\d{2})(\d{7})', '$1-$2', ['8(?:0[0-7]|9)'], '0$1', null, false, '0$1-$2'],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[5-8]'], '0$1', null, false, '0$1 $2 $3 $4 $5'],
    ];

    protected const TOLL_FREE = ['80[0-7]\d{6}', '801234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:592(?:4[0-2]|93)|80[89]\d\d)\d{4}', '592401234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[5-8]\d{8})$)(?:(?:89\d{7})$(*MARK:4)|(?:80[0-7]\d{6})$(*MARK:3)|(?:(?:592(?:4[0-2]|93)|80[89]\d\d)\d{4})$(*MARK:6)|(?=(?:5(?:(?:18|4[0679]|5[03])\d|2(?:[0-25-79]\d|3[1-578]|4[02-46-8]|8[0235-9])|3(?:[0-47]\d|5[02-9]|6[02-8]|8[014-9]|9[3-9]))\d{5})$)(?:(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6})$(*MARK:2)|(?:5(?:(?:18|4[0679]|5[03])\d|2(?:[0-25-79]\d|3[1-578]|4[02-46-8]|8[0235-9])|3(?:[0-47]\d|5[02-9]|6[02-8]|8[014-9]|9[3-9]))\d{5})$(*MARK:0)|(?:(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:892))(?:(\d{4})(\d{5}))$(*MARK:0)|(?=(?:8(?:0[0-7]|9)))(?:(\d{2})(\d{7}))$(*MARK:1)|(?=(?:[5-8]))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mainCountryForCode = true;
    protected bool $mobileNumberPortableRegion = true;
}
