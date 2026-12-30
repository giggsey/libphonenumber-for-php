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
class PhoneNumberMetadata_CH extends PhoneMetadata
{
    protected const ID = 'CH';
    protected const COUNTRY_CODE = 41;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['8\d{11}|[2-9]\d{8}', null, [9, 12], []];
    protected const MOBILE = ['(?:6[89]|7[235-9])\d{7}', '781234567', [9], []];
    protected const PREMIUM_RATE = ['90[016]\d{6}', '900123456', [9], []];
    protected const FIXED_LINE = ['(?:2[12467]|3[1-4]|4[134]|5[256]|6[12]|[7-9]1)\d{7}', '212345678', [9], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['8[047]|90'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[2-79]|81'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['8'], '0$1', null, false, '0$1 $2 $3 $4 $5'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = ['84[0248]\d{6}', '840123456', [9], []];
    protected const PERSONAL_NUMBER = ['878\d{6}', '878123456', [9], []];
    protected const VOIP = [];
    protected const PAGER = ['74[0248]\d{6}', '740123456', [9], []];
    protected const UAN = ['5[18]\d{7}', '581234567', [9], []];
    protected const VOICEMAIL = ['860\d{9}', '860123456789', [12], []];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:8\d{11}|[2-9]\d{8})$)(?:(?:90[016]\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:84[0248]\d{6})$(*MARK:5)|(?:878\d{6})$(*MARK:7)|(?:74[0248]\d{6})$(*MARK:8)|(?:5[18]\d{7})$(*MARK:9)|(?=(?:(?:2[12467]|3[1-4]|4[134]|5[256]|6[12]|[7-9]1)\d{7})$)(?:(?:6[89]|7[235-9])\d{7})$(*MARK:2)|(?:(?:2[12467]|3[1-4]|4[134]|5[256]|6[12]|[7-9]1)\d{7})$(*MARK:0)|(?:(?:6[89]|7[235-9])\d{7})$(*MARK:1))/',
        12 => '/^(?=(?:8\d{11}|[2-9]\d{8})$)(?:(?:860\d{9})$(*MARK:28))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8[047]|90))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[2-79]|81))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
