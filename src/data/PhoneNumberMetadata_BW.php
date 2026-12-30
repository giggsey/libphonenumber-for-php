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
class PhoneNumberMetadata_BW extends PhoneMetadata
{
    protected const ID = 'BW';
    protected const COUNTRY_CODE = 267;
    protected const GENERAL_DESC = ['90\d{5}|(?:0800|[2-6]|(?:7|800)\d)\d{6}', null, [7, 8, 10], []];

    protected const MOBILE = [
        '7(?:[1-8]\d{3}|9(?:(?:[03]\d|2[0-7])\d|1(?:0[13-9]|1[0-35-9]|2\d|3[0-8])))\d{3}',
        '71123456',
        [8],
        [],
    ];

    protected const PREMIUM_RATE = ['90\d{5}', '9012345', [7], []];

    protected const FIXED_LINE = [
        '(?:2(?:1[01]|31|[469]\d|5[0-2]|7[5-7]|89)|3(?:[15-79]\d|2[1-5]|45|8[0-5])|4(?:[38]0|42|51|[679]\d)|5(?:[056][01]|1[23]|2[034]|[347-9]\d)|6(?:0[01]|[258]\d|[34]0|6[03]))\d{4}',
        '2401234',
        [7],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{5})', '$1 $2', ['90'], null, null, false],
        ['(\d{3})(\d{4})', '$1 $2', ['[2-6]'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['7'], null, null, false],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['0'], null, null, false],
        ['(\d{3})(\d{4})(\d{3})', '$1 $2 $3', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['(?:0800|800\d)\d{6}', '0800012345', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:90\d{5}|(?:0800|[2-6]|(?:7|800)\d)\d{6})$)(?:(?:90\d{5})$(*MARK:4)|(?:(?:2(?:1[01]|31|[469]\d|5[0-2]|7[5-7]|89)|3(?:[15-79]\d|2[1-5]|45|8[0-5])|4(?:[38]0|42|51|[679]\d)|5(?:[056][01]|1[23]|2[034]|[347-9]\d)|6(?:0[01]|[258]\d|[34]0|6[03]))\d{4})$(*MARK:0))/',
        8 => '/^(?=(?:90\d{5}|(?:0800|[2-6]|(?:7|800)\d)\d{6})$)(?:(?:7(?:[1-8]\d{3}|9(?:(?:[03]\d|2[0-7])\d|1(?:0[13-9]|1[0-35-9]|2\d|3[0-8])))\d{3})$(*MARK:1))/',
        10 => '/^(?=(?:90\d{5}|(?:0800|[2-6]|(?:7|800)\d)\d{6})$)(?:(?:(?:0800|800\d)\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:90))(?:(\d{2})(\d{5}))$(*MARK:0)|(?=(?:[2-6]))(?:(\d{3})(\d{4}))$(*MARK:1)|(?=(?:7))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:0))(?:(\d{4})(\d{3})(\d{3}))$(*MARK:3)|(?=(?:8))(?:(\d{3})(\d{4})(\d{3}))$(*MARK:4))/';

    protected ?string $internationalPrefix = '00';
}
