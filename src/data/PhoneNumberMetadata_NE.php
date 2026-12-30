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
class PhoneNumberMetadata_NE extends PhoneMetadata
{
    protected const ID = 'NE';
    protected const COUNTRY_CODE = 227;
    protected const GENERAL_DESC = ['[027-9]\d{7}', null, [8], []];
    protected const MOBILE = ['(?:23|7[0467]|[89]\d)\d{6}', '93123456', [], []];
    protected const PREMIUM_RATE = ['09\d{6}', '09123456', [], []];

    protected const FIXED_LINE = [
        '2(?:0(?:20|3[1-8]|4[13-5]|5[14]|6[14578]|7[1-578])|1(?:4[145]|5[14]|6[14-68]|7[169]|88))\d{4}',
        '20201234',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['08'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[089]|2[013]|7[0467]'], null, null, false],
    ];

    protected const TOLL_FREE = ['08\d{6}', '08123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[027-9]\d{7})$)(?:(?:09\d{6})$(*MARK:4)|(?:08\d{6})$(*MARK:3)|(?=(?:2(?:0(?:20|3[1-8]|4[13-5]|5[14]|6[14578]|7[1-578])|1(?:4[145]|5[14]|6[14-68]|7[169]|88))\d{4})$)(?:(?:23|7[0467]|[89]\d)\d{6})$(*MARK:2)|(?:2(?:0(?:20|3[1-8]|4[13-5]|5[14]|6[14578]|7[1-578])|1(?:4[145]|5[14]|6[14-68]|7[169]|88))\d{4})$(*MARK:0)|(?:(?:23|7[0467]|[89]\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:08))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[089]|2[013]|7[0467]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
