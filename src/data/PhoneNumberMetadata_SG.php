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
class PhoneNumberMetadata_SG extends PhoneMetadata
{
    protected const ID = 'SG';
    protected const COUNTRY_CODE = 65;
    protected const GENERAL_DESC = ['(?:(?:1\d|8)\d\d|7000)\d{7}|[3689]\d{7}', null, [8, 10, 11], []];
    protected const MOBILE = ['80[1-9]\d{5}|(?:8[1-9]|9[0-8])\d{6}', '81234567', [8], []];
    protected const PREMIUM_RATE = ['1900\d{7}', '19001234567', [11], []];
    protected const FIXED_LINE = ['662[0-24-9]\d{4}|6(?:[0-578]\d|6[013-57-9]|9[0-35-9])\d{5}', '61234567', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4,5})', '$1', ['1[013-9]|77', '1(?:[013-8]|9(?:0[1-9]|[1-9]))|77'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[369]|8(?:0[1-9]|[1-9])'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{4})(\d{4})(\d{3})', '$1 $2 $3', ['7'], null, null, false],
        ['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['(?:18|8)00\d{7}', '18001234567', [10, 11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:3[12]\d|666)\d{5}', '31234567', [8], []];
    protected const PAGER = [];
    protected const UAN = ['7000\d{7}', '70001234567', [11], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['[369]|8(?:0[1-9]|[1-9])'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{4})(\d{4})(\d{3})', '$1 $2 $3', ['7'], null, null, false],
        ['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:(?:1\d|8)\d\d|7000)\d{7}|[3689]\d{7})$)(?:(?:(?:3[12]\d|666)\d{5})$(*MARK:6)|(?=(?:662[0-24-9]\d{4}|6(?:[0-578]\d|6[013-57-9]|9[0-35-9])\d{5})$)(?:80[1-9]\d{5}|(?:8[1-9]|9[0-8])\d{6})$(*MARK:2)|(?:662[0-24-9]\d{4}|6(?:[0-578]\d|6[013-57-9]|9[0-35-9])\d{5})$(*MARK:0)|(?:80[1-9]\d{5}|(?:8[1-9]|9[0-8])\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:(?:(?:1\d|8)\d\d|7000)\d{7}|[3689]\d{7})$)(?:(?:(?:18|8)00\d{7})$(*MARK:3))/',
        11 => '/^(?=(?:(?:(?:1\d|8)\d\d|7000)\d{7}|[3689]\d{7})$)(?:(?:1900\d{7})$(*MARK:4)|(?:(?:18|8)00\d{7})$(*MARK:3)|(?:7000\d{7})$(*MARK:9))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1(?:[013-8]|9(?:0[1-9]|[1-9]))|77))(?:(\d{4,5}))$(*MARK:0)|(?=(?:[369]|8(?:0[1-9]|[1-9])))(?:(\d{4})(\d{4}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:7))(?:(\d{4})(\d{4})(\d{3}))$(*MARK:3)|(?=(?:1))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:4))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[369]|8(?:0[1-9]|[1-9])))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:7))(?:(\d{4})(\d{4})(\d{3}))$(*MARK:2)|(?=(?:1))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:3))/';

    protected ?string $internationalPrefix = '0[0-3]\d';
    protected bool $mobileNumberPortableRegion = true;
}
