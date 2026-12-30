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
class PhoneNumberMetadata_KW extends PhoneMetadata
{
    protected const ID = 'KW';
    protected const COUNTRY_CODE = 965;
    protected const GENERAL_DESC = ['18\d{5}|(?:[2569]\d|41)\d{6}', null, [7, 8], []];

    protected const MOBILE = [
        '(?:41\d\d|5(?:(?:[05]\d|1[0-7]|6[56])\d|2(?:22|5[25])|7(?:55|77)|88[58]|999)|6(?:(?:0[034679]|5[015-9]|6\d)\d|1(?:00|11|6[16])|2[26]2|3[36]3|4[46]4|7(?:0[013-9]|[67]\d)|8[68]8|9(?:[069]\d|3[039]))|9(?:(?:[04679]\d|8[057-9])\d|1(?:00|1[01]|99)|2(?:00|2\d)|3(?:00|3[03])|5(?:00|5\d)))\d{4}',
        '50012345',
        [8],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '2(?:[23]\d\d|4(?:[1-35-9]\d|44)|5(?:0[034]|[2-46]\d|5[1-3]|7[1-7]))\d{4}',
        '22345678',
        [8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{3,4})', '$1 $2', ['[169]|2(?:[235]|4[1-35-9])|52'], null, null, false],
        ['(\d{3})(\d{5})', '$1 $2', ['[245]'], null, null, false],
    ];

    protected const TOLL_FREE = ['18\d{5}', '1801234', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:18\d{5}|(?:[2569]\d|41)\d{6})$)(?:(?:18\d{5})$(*MARK:3))/',
        '/^(?=(?:18\d{5}|(?:[2569]\d|41)\d{6})$)(?:(?=(?:2(?:[23]\d\d|4(?:[1-35-9]\d|44)|5(?:0[034]|[2-46]\d|5[1-3]|7[1-7]))\d{4})$)(?:(?:41\d\d|5(?:(?:[05]\d|1[0-7]|6[56])\d|2(?:22|5[25])|7(?:55|77)|88[58]|999)|6(?:(?:0[034679]|5[015-9]|6\d)\d|1(?:00|11|6[16])|2[26]2|3[36]3|4[46]4|7(?:0[013-9]|[67]\d)|8[68]8|9(?:[069]\d|3[039]))|9(?:(?:[04679]\d|8[057-9])\d|1(?:00|1[01]|99)|2(?:00|2\d)|3(?:00|3[03])|5(?:00|5\d)))\d{4})$(*MARK:2)|(?:2(?:[23]\d\d|4(?:[1-35-9]\d|44)|5(?:0[034]|[2-46]\d|5[1-3]|7[1-7]))\d{4})$(*MARK:0)|(?:(?:41\d\d|5(?:(?:[05]\d|1[0-7]|6[56])\d|2(?:22|5[25])|7(?:55|77)|88[58]|999)|6(?:(?:0[034679]|5[015-9]|6\d)\d|1(?:00|11|6[16])|2[26]2|3[36]3|4[46]4|7(?:0[013-9]|[67]\d)|8[68]8|9(?:[069]\d|3[039]))|9(?:(?:[04679]\d|8[057-9])\d|1(?:00|1[01]|99)|2(?:00|2\d)|3(?:00|3[03])|5(?:00|5\d)))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[169]|2(?:[235]|4[1-35-9])|52))(?:(\d{4})(\d{3,4}))$(*MARK:0)|(?=(?:[245]))(?:(\d{3})(\d{5}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
