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
class PhoneNumberMetadata_MQ extends PhoneMetadata
{
    protected const ID = 'MQ';
    protected const COUNTRY_CODE = 596;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['7091\d{5}|(?:[56]9|[89]\d)\d{7}', null, [9], []];
    protected const MOBILE = ['(?:69[67]\d\d|7091[0-3])\d{4}', '696201234', [], []];
    protected const PREMIUM_RATE = ['8[129]\d{7}', '810123456', [], []];

    protected const FIXED_LINE = [
        '(?:59(?:6(?:[03-7]\d|1[05]|2[7-9]|8[0-39]|9[04-9])|89\d)|80[6-9]\d\d|9(?:477[6-9]|767[4589]))\d{4}',
        '596301234',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[5-79]|8(?:0[6-9]|[36])'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '800012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:397[0-3]|477[0-5]|76(?:6\d|7[0-367]))\d{4}', '976612345', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:7091\d{5}|(?:[56]9|[89]\d)\d{7})$)(?:(?:8[129]\d{7})$(*MARK:4)|(?:80[0-5]\d{6})$(*MARK:3)|(?:9(?:397[0-3]|477[0-5]|76(?:6\d|7[0-367]))\d{4})$(*MARK:6)|(?=(?:(?:59(?:6(?:[03-7]\d|1[05]|2[7-9]|8[0-39]|9[04-9])|89\d)|80[6-9]\d\d|9(?:477[6-9]|767[4589]))\d{4})$)(?:(?:69[67]\d\d|7091[0-3])\d{4})$(*MARK:2)|(?:(?:59(?:6(?:[03-7]\d|1[05]|2[7-9]|8[0-39]|9[04-9])|89\d)|80[6-9]\d\d|9(?:477[6-9]|767[4589]))\d{4})$(*MARK:0)|(?:(?:69[67]\d\d|7091[0-3])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[5-79]|8(?:0[6-9]|[36])))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
