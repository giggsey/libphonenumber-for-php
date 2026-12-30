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
class PhoneNumberMetadata_TJ extends PhoneMetadata
{
    protected const ID = 'TJ';
    protected const COUNTRY_CODE = 992;
    protected const GENERAL_DESC = ['(?:[0-57-9]\d|66)\d{7}', null, [9], [3, 5, 6, 7]];

    protected const MOBILE = [
        '(?:33[03-9]|4(?:1[18]|4[02-479])|81[1-9])\d{6}|(?:[09]\d|1[0-27-9]|2[0-27]|3[08]|40|5[05]|66|7[0157-9]|8[07-9])\d{7}',
        '917123456',
        [],
        [],
    ];

    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:3(?:1[3-5]|2[245]|3[12]|4[24-7]|5[25]|72)|4(?:46|74|87))\d{6}',
        '372123456',
        [],
        [3, 5, 6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{6})(\d)(\d{2})', '$1 $2 $3', ['331', '3317'], null, null, false],
        ['(\d{3})(\d{2})(\d{4})', '$1 $2 $3', ['44[02-479]|[34]7'], null, null, false],
        ['(\d{4})(\d)(\d{4})', '$1 $2 $3', ['3(?:[1245]|3[12])'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['\d'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:[0-57-9]\d|66)\d{7})$)(?:(?=(?:(?:3(?:1[3-5]|2[245]|3[12]|4[24-7]|5[25]|72)|4(?:46|74|87))\d{6})$)(?:(?:33[03-9]|4(?:1[18]|4[02-479])|81[1-9])\d{6}|(?:[09]\d|1[0-27-9]|2[0-27]|3[08]|40|5[05]|66|7[0157-9]|8[07-9])\d{7})$(*MARK:2)|(?:(?:3(?:1[3-5]|2[245]|3[12]|4[24-7]|5[25]|72)|4(?:46|74|87))\d{6})$(*MARK:0)|(?:(?:33[03-9]|4(?:1[18]|4[02-479])|81[1-9])\d{6}|(?:[09]\d|1[0-27-9]|2[0-27]|3[08]|40|5[05]|66|7[0157-9]|8[07-9])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:3317))(?:(\d{6})(\d)(\d{2}))$(*MARK:0)|(?=(?:44[02-479]|[34]7))(?:(\d{3})(\d{2})(\d{4}))$(*MARK:1)|(?=(?:3(?:[1245]|3[12])))(?:(\d{4})(\d)(\d{4}))$(*MARK:2)|(?=(?:\d))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:3))/';

    protected ?string $internationalPrefix = '810';
    protected ?string $preferredInternationalPrefix = '8~10';
}
