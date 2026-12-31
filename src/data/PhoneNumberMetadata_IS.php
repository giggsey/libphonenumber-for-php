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
class PhoneNumberMetadata_IS extends PhoneMetadata
{
    protected const ID = 'IS';
    protected const COUNTRY_CODE = 354;
    protected const GENERAL_DESC = ['(?:38\d|[4-9])\d{6}', null, [7, 9], []];

    protected const MOBILE = [
        '(?:38[589]\d\d|6(?:1[1-8]|2[0-6]|3[026-9]|4[014679]|5[0159]|6[0-69]|70|8[06-8]|9\d)|7(?:5[057]|[6-9]\d)|8(?:2[0-59]|[3-69]\d|8[238]))\d{4}',
        '6111234',
        [],
        [],
    ];

    protected const PREMIUM_RATE = [
        '90(?:0\d|1[5-79]|2[015-79]|3[135-79]|4[125-7]|5[25-79]|7[1-37]|8[0-35-7])\d{3}',
        '9001234',
        [7],
        [],
    ];

    protected const FIXED_LINE = [
        '(?:4(?:1[0-24-69]|2[0-7]|[37][0-8]|4[0-24589]|5[0-68]|6\d|8[0-36-8])|5(?:05|[156]\d|2[02578]|3[0-579]|4[03-7]|7[0-2578]|8[0-35-9]|9[013-689])|872)\d{4}',
        '4101234',
        [7],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[4-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['3'], null, null, false],
    ];

    protected const TOLL_FREE = ['80[0-8]\d{4}', '8001234', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['49[0-24-79]\d{4}', '4921234', [7], []];
    protected const PAGER = [];
    protected const UAN = ['809\d{4}', '8091234', [7], []];
    protected const VOICEMAIL = ['(?:689|8(?:7[18]|80)|95[48])\d{4}', '6891234', [7], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:38\d|[4-9])\d{6})$)(?:(?:90(?:0\d|1[5-79]|2[015-79]|3[135-79]|4[125-7]|5[25-79]|7[1-37]|8[0-35-7])\d{3})$(*MARK:4)|(?:80[0-8]\d{4})$(*MARK:3)|(?:49[0-24-79]\d{4})$(*MARK:6)|(?:809\d{4})$(*MARK:9)|(?:(?:689|8(?:7[18]|80)|95[48])\d{4})$(*MARK:28)|(?=(?:(?:4(?:1[0-24-69]|2[0-7]|[37][0-8]|4[0-24589]|5[0-68]|6\d|8[0-36-8])|5(?:05|[156]\d|2[02578]|3[0-579]|4[03-7]|7[0-2578]|8[0-35-9]|9[013-689])|872)\d{4})$)(?:(?:38[589]\d\d|6(?:1[1-8]|2[0-6]|3[026-9]|4[014679]|5[0159]|6[0-69]|70|8[06-8]|9\d)|7(?:5[057]|[6-9]\d)|8(?:2[0-59]|[3-69]\d|8[238]))\d{4})$(*MARK:2)|(?:(?:4(?:1[0-24-69]|2[0-7]|[37][0-8]|4[0-24589]|5[0-68]|6\d|8[0-36-8])|5(?:05|[156]\d|2[02578]|3[0-579]|4[03-7]|7[0-2578]|8[0-35-9]|9[013-689])|872)\d{4})$(*MARK:0)|(?:(?:38[589]\d\d|6(?:1[1-8]|2[0-6]|3[026-9]|4[014679]|5[0159]|6[0-69]|70|8[06-8]|9\d)|7(?:5[057]|[6-9]\d)|8(?:2[0-59]|[3-69]\d|8[238]))\d{4})$(*MARK:1))/',
        9 => '/^(?=(?:(?:38\d|[4-9])\d{6})$)(?:(?:(?:38[589]\d\d|6(?:1[1-8]|2[0-6]|3[026-9]|4[014679]|5[0159]|6[0-69]|70|8[06-8]|9\d)|7(?:5[057]|[6-9]\d)|8(?:2[0-59]|[3-69]\d|8[238]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[4-9]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:3))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00|1(?:0(?:01|[12]0)|100)';
    protected ?string $preferredInternationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
