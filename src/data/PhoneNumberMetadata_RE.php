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
class PhoneNumberMetadata_RE extends PhoneMetadata
{
    protected const ID = 'RE';
    protected const COUNTRY_CODE = 262;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['709\d{6}|(?:26|[689]\d)\d{7}', null, [9], []];

    protected const MOBILE = [
        '(?:69(?:2\d\d|3(?:[06][0-6]|1[0-3]|2[0-2]|3[0-39]|4\d|5[0-5]|7[0-37]|8[0-8]|9[0-479]))|7092[0-3])\d{4}',
        '692123456',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['89[1-37-9]\d{6}', '891123456', [], []];
    protected const FIXED_LINE = ['2631[0-6]\d{4}|26(?:2\d|30|88)\d{5}', '262161234', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[26-9]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80\d{7}', '801234567', [], []];
    protected const SHARED_COST = ['8(?:1[019]|2[0156]|84|90)\d{6}', '810123456', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:399[0-3]|479[0-6]|76(?:2[278]|3[0-37]))\d{4}', '939901234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:709\d{6}|(?:26|[689]\d)\d{7})$)(?:(?:89[1-37-9]\d{6})$(*MARK:4)|(?:80\d{7})$(*MARK:3)|(?:8(?:1[019]|2[0156]|84|90)\d{6})$(*MARK:5)|(?:9(?:399[0-3]|479[0-6]|76(?:2[278]|3[0-37]))\d{4})$(*MARK:6)|(?=(?:2631[0-6]\d{4}|26(?:2\d|30|88)\d{5})$)(?:(?:69(?:2\d\d|3(?:[06][0-6]|1[0-3]|2[0-2]|3[0-39]|4\d|5[0-5]|7[0-37]|8[0-8]|9[0-479]))|7092[0-3])\d{4})$(*MARK:2)|(?:2631[0-6]\d{4}|26(?:2\d|30|88)\d{5})$(*MARK:0)|(?:(?:69(?:2\d\d|3(?:[06][0-6]|1[0-3]|2[0-2]|3[0-39]|4\d|5[0-5]|7[0-37]|8[0-8]|9[0-479]))|7092[0-3])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[26-9]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mainCountryForCode = true;
}
