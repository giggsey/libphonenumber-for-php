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
class PhoneNumberMetadata_YT extends PhoneMetadata
{
    protected const ID = 'YT';
    protected const COUNTRY_CODE = 262;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:639\d|7093)\d{5}|(?:26|80|9\d)\d{7}', null, [9], []];

    protected const MOBILE = [
        '(?:639(?:0[0-79]|1[019]|[267]\d|3[09]|40|5[05-9]|9[04-79])|7093[5-7])\d{4}',
        '639012345',
        [],
        [],
    ];

    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['26(?:89\d|9(?:0[0-467]|15|5[0-4]|6\d|[78]0))\d{4}', '269601234', [], []];
    protected const TOLL_FREE = ['80\d{7}', '801234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:(?:39|47)8[01]|769\d)\d{4}', '939801234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:639\d|7093)\d{5}|(?:26|80|9\d)\d{7})$)(?:(?:80\d{7})$(*MARK:3)|(?:9(?:(?:39|47)8[01]|769\d)\d{4})$(*MARK:6)|(?=(?:26(?:89\d|9(?:0[0-467]|15|5[0-4]|6\d|[78]0))\d{4})$)(?:(?:639(?:0[0-79]|1[019]|[267]\d|3[09]|40|5[05-9]|9[04-79])|7093[5-7])\d{4})$(*MARK:2)|(?:26(?:89\d|9(?:0[0-467]|15|5[0-4]|6\d|[78]0))\d{4})$(*MARK:0)|(?:(?:639(?:0[0-79]|1[019]|[267]\d|3[09]|40|5[05-9]|9[04-79])|7093[5-7])\d{4})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
