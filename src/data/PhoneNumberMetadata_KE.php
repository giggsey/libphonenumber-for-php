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
class PhoneNumberMetadata_KE extends PhoneMetadata
{
    protected const ID = 'KE';
    protected const COUNTRY_CODE = 254;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[17]\d\d|900)\d{6}|(?:2|80)0\d{6,7}|[4-6]\d{6,8}', null, [7, 8, 9, 10], []];
    protected const MOBILE = ['(?:1(?:0[0-8]|[18]\d|2[014]|3[05-9]|4[0-6])|7\d\d)\d{6}', '712123456', [9], []];
    protected const PREMIUM_RATE = ['900[02-9]\d{5}', '900223456', [9], []];

    protected const FIXED_LINE = [
        '(?:4[245]|5[1-79]|6[01457-9])\d{5,7}|(?:4[136]|5[08]|62)\d{7}|(?:[24]0|66)\d{6,7}',
        '202012345',
        [7, 8, 9],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{5,7})', '$1 $2', ['[24-6]'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{6})', '$1 $2', ['[17]'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800[02-8]\d{5,6}', '800223456', [9, 10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[17]\d\d|900)\d{6}|(?:2|80)0\d{6,7}|[4-6]\d{6,8})$)(?:(?:(?:4[245]|5[1-79]|6[01457-9])\d{5,7}|(?:4[136]|5[08]|62)\d{7}|(?:[24]0|66)\d{6,7})$(*MARK:0))/',
        '/^(?=(?:(?:[17]\d\d|900)\d{6}|(?:2|80)0\d{6,7}|[4-6]\d{6,8})$)(?:(?:(?:4[245]|5[1-79]|6[01457-9])\d{5,7}|(?:4[136]|5[08]|62)\d{7}|(?:[24]0|66)\d{6,7})$(*MARK:0))/',
        '/^(?=(?:(?:[17]\d\d|900)\d{6}|(?:2|80)0\d{6,7}|[4-6]\d{6,8})$)(?:(?:900[02-9]\d{5})$(*MARK:4)|(?:800[02-8]\d{5,6})$(*MARK:3)|(?=(?:(?:4[245]|5[1-79]|6[01457-9])\d{5,7}|(?:4[136]|5[08]|62)\d{7}|(?:[24]0|66)\d{6,7})$)(?:(?:1(?:0[0-8]|[18]\d|2[014]|3[05-9]|4[0-6])|7\d\d)\d{6})$(*MARK:2)|(?:(?:4[245]|5[1-79]|6[01457-9])\d{5,7}|(?:4[136]|5[08]|62)\d{7}|(?:[24]0|66)\d{6,7})$(*MARK:0)|(?:(?:1(?:0[0-8]|[18]\d|2[014]|3[05-9]|4[0-6])|7\d\d)\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[17]\d\d|900)\d{6}|(?:2|80)0\d{6,7}|[4-6]\d{6,8})$)(?:(?:800[02-8]\d{5,6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[24-6]))(?:(\d{2})(\d{5,7}))$(*MARK:0)|(?=(?:[17]))(?:(\d{3})(\d{6}))$(*MARK:1)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '000';
    protected bool $mobileNumberPortableRegion = true;
}
