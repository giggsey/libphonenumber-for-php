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
class PhoneNumberMetadata_NO extends PhoneMetadata
{
    protected const ID = 'NO';
    protected const COUNTRY_CODE = 47;
    protected const LEADING_DIGITS = '[02-689]|7[0-8]';
    protected const GENERAL_DESC = ['(?:0|[2-9]\d{3})\d{4}', null, [5, 8], []];
    protected const MOBILE = ['45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6}', '40612345', [8], []];
    protected const PREMIUM_RATE = ['82[09]\d{5}', '82012345', [8], []];
    protected const FIXED_LINE = ['(?:2[1-4]|3[1-3578]|5[1-35-7]|6[1-46-9]|7[0-8])\d{6}', '21234567', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{3})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[2-79]'], null, null, false],
    ];

    protected const TOLL_FREE = ['80[01]\d{5}', '80012345', [8], []];
    protected const SHARED_COST = ['810(?:0[0-6]|[2-8]\d)\d{3}', '81021234', [8], []];
    protected const PERSONAL_NUMBER = ['880\d{5}', '88012345', [8], []];
    protected const VOIP = ['85[0-5]\d{5}', '85012345', [8], []];
    protected const PAGER = [];
    protected const UAN = ['(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3}', '02000', [], []];
    protected const VOICEMAIL = ['81[23]\d{5}', '81212345', [8], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:(?:0|[2-9]\d{3})\d{4})$)(?:(?:(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3})$(*MARK:9))/',
        8 => '/^(?=(?:(?:0|[2-9]\d{3})\d{4})$)(?:(?:82[09]\d{5})$(*MARK:4)|(?:80[01]\d{5})$(*MARK:3)|(?:810(?:0[0-6]|[2-8]\d)\d{3})$(*MARK:5)|(?:85[0-5]\d{5})$(*MARK:6)|(?:880\d{5})$(*MARK:7)|(?:(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3})$(*MARK:9)|(?:81[23]\d{5})$(*MARK:28)|(?=(?:(?:2[1-4]|3[1-3578]|5[1-35-7]|6[1-46-9]|7[0-8])\d{6})$)(?:45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6})$(*MARK:2)|(?:(?:2[1-4]|3[1-3578]|5[1-35-7]|6[1-46-9]|7[0-8])\d{6})$(*MARK:0)|(?:45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8))(?:(\d{3})(\d{2})(\d{3}))$(*MARK:0)|(?=(?:[2-79]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mainCountryForCode = true;
    protected bool $mobileNumberPortableRegion = true;
}
