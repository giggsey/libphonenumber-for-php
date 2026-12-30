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
class PhoneNumberMetadata_SJ extends PhoneMetadata
{
    protected const ID = 'SJ';
    protected const COUNTRY_CODE = 47;
    protected const LEADING_DIGITS = '79';
    protected const GENERAL_DESC = ['0\d{4}|(?:[489]\d|79)\d{6}', null, [5, 8], []];
    protected const MOBILE = ['45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6}', '41234567', [8], []];
    protected const PREMIUM_RATE = ['82[09]\d{5}', '82012345', [8], []];
    protected const FIXED_LINE = ['79\d{6}', '79123456', [8], []];
    protected const TOLL_FREE = ['80[01]\d{5}', '80012345', [8], []];
    protected const SHARED_COST = ['810(?:0[0-6]|[2-8]\d)\d{3}', '81021234', [8], []];
    protected const PERSONAL_NUMBER = ['880\d{5}', '88012345', [8], []];
    protected const VOIP = ['85[0-5]\d{5}', '85012345', [8], []];
    protected const PAGER = [];
    protected const UAN = ['(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3}', '02000', [], []];
    protected const VOICEMAIL = ['81[23]\d{5}', '81212345', [8], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:0\d{4}|(?:[489]\d|79)\d{6})$)(?:(?:(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3})$(*MARK:9))/',
        8 => '/^(?=(?:0\d{4}|(?:[489]\d|79)\d{6})$)(?:(?:82[09]\d{5})$(*MARK:4)|(?:80[01]\d{5})$(*MARK:3)|(?:810(?:0[0-6]|[2-8]\d)\d{3})$(*MARK:5)|(?:85[0-5]\d{5})$(*MARK:6)|(?:880\d{5})$(*MARK:7)|(?:(?:0[235-9]|81(?:0(?:0[7-9]|1\d)|5\d\d))\d{3})$(*MARK:9)|(?:81[23]\d{5})$(*MARK:28)|(?=(?:79\d{6})$)(?:45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6})$(*MARK:2)|(?:79\d{6})$(*MARK:0)|(?:45(?:[0-24-9]\d|3[0-57-9])\d{4}|(?:4[016-8]|9\d)\d{6})$(*MARK:1))/',
    ];

    protected ?string $internationalPrefix = '00';
}
