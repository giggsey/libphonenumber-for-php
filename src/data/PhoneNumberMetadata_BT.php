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
class PhoneNumberMetadata_BT extends PhoneMetadata
{
    protected const ID = 'BT';
    protected const COUNTRY_CODE = 975;
    protected const GENERAL_DESC = ['[178]\d{7}|[2-8]\d{6}', null, [7, 8], [6]];
    protected const MOBILE = ['(?:1[67]|[78]7)\d{6}', '17123456', [8], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:2[3-6]|[34][5-7]|5[236]|6[2-46]|7[246]|8[2-4])\d{5}', '2345678', [7], [6]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})', '$1 $2', ['[2-7]'], null, null, false],
        ['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['[2-6]|7[246]|8[2-4]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['1[67]|[78]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['[2-6]|7[246]|8[2-4]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['1[67]|[78]'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[178]\d{7}|[2-8]\d{6})$)(?:(?:(?:2[3-6]|[34][5-7]|5[236]|6[2-46]|7[246]|8[2-4])\d{5})$(*MARK:0))/',
        '/^(?=(?:[178]\d{7}|[2-8]\d{6})$)(?:(?:(?:1[67]|[78]7)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-7]))(?:(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[2-6]|7[246]|8[2-4]))(?:(\d)(\d{3})(\d{3}))$(*MARK:1)|(?=(?:1[67]|[78]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-6]|7[246]|8[2-4]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0)|(?=(?:1[67]|[78]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
