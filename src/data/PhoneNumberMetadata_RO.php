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
class PhoneNumberMetadata_RO extends PhoneMetadata
{
    protected const ID = 'RO';
    protected const COUNTRY_CODE = 40;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[2378]\d|90)\d{7}|[23]\d{5}', null, [6, 9], []];
    protected const MOBILE = ['7020\d{5}|7(?:0[013-9]|1[0-3]|[2-7]\d|8[03-8]|9[0-39])\d{6}', '712034567', [9], []];
    protected const PREMIUM_RATE = ['90[0136]\d{6}', '900123456', [9], []];
    protected const FIXED_LINE = ['[23][13-6]\d{7}|(?:2(?:19\d|[3-6]\d9)|31\d\d)\d\d', '211234567', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})', '$1 $2', ['2[3-6]', '2[3-6]\d9'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{4})', '$1 $2', ['219|31'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[23]1'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[237-9]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = ['801\d{6}', '801123456', [9], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['(?:37\d|80[578])\d{6}', '372123456', [9], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:[2378]\d|90)\d{7}|[23]\d{5})$)(?:(?:[23][13-6]\d{7}|(?:2(?:19\d|[3-6]\d9)|31\d\d)\d\d)$(*MARK:0))/',
        9 => '/^(?=(?:(?:[2378]\d|90)\d{7}|[23]\d{5})$)(?:(?:90[0136]\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:801\d{6})$(*MARK:5)|(?:(?:37\d|80[578])\d{6})$(*MARK:9)|(?=(?:[23][13-6]\d{7}|(?:2(?:19\d|[3-6]\d9)|31\d\d)\d\d)$)(?:7020\d{5}|7(?:0[013-9]|1[0-3]|[2-7]\d|8[03-8]|9[0-39])\d{6})$(*MARK:2)|(?:[23][13-6]\d{7}|(?:2(?:19\d|[3-6]\d9)|31\d\d)\d\d)$(*MARK:0)|(?:7020\d{5}|7(?:0[013-9]|1[0-3]|[2-7]\d|8[03-8]|9[0-39])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2[3-6]\d9))(?:(\d{3})(\d{3}))$(*MARK:0)|(?=(?:219|31))(?:(\d{2})(\d{4}))$(*MARK:1)|(?=(?:[23]1))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:[237-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected ?string $preferredExtnPrefix = ' int ';
    protected bool $mobileNumberPortableRegion = true;
}
