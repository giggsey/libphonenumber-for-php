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
class PhoneNumberMetadata_YE extends PhoneMetadata
{
    protected const ID = 'YE';
    protected const COUNTRY_CODE = 967;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:1|7\d)\d{7}|[1-7]\d{6}', null, [7, 8, 9], [6]];
    protected const MOBILE = ['7[0-378]\d{7}', '712345678', [9], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '78[0-7]\d{4}|17\d{6}|(?:[12][2-68]|3[2358]|4[2-58]|5[2-6]|6[3-58]|7[24-6])\d{5}',
        '1234567',
        [7, 8],
        [6],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{3,4})', '$1 $2 $3', ['[1-6]|7(?:[24-6]|8[0-7])'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['7'], '0$1', null, false, '0$1 $2 $3'],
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
        7 => '/^(?=(?:(?:1|7\d)\d{7}|[1-7]\d{6})$)(?:(?:78[0-7]\d{4}|17\d{6}|(?:[12][2-68]|3[2358]|4[2-58]|5[2-6]|6[3-58]|7[24-6])\d{5})$(*MARK:0))/',
        '/^(?=(?:(?:1|7\d)\d{7}|[1-7]\d{6})$)(?:(?:78[0-7]\d{4}|17\d{6}|(?:[12][2-68]|3[2358]|4[2-58]|5[2-6]|6[3-58]|7[24-6])\d{5})$(*MARK:0))/',
        '/^(?=(?:(?:1|7\d)\d{7}|[1-7]\d{6})$)(?:(?:7[0-378]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1-6]|7(?:[24-6]|8[0-7])))(?:(\d)(\d{3})(\d{3,4}))$(*MARK:0)|(?=(?:7))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
