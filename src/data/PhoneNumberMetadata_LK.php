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
class PhoneNumberMetadata_LK extends PhoneMetadata
{
    protected const ID = 'LK';
    protected const COUNTRY_CODE = 94;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-9]\d{8}', null, [9], [7]];
    protected const MOBILE = ['7(?:[0-25-8]\d|4[0-4])\d{6}', '712345678', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:12[2-9]|602|8[12]\d|9(?:1\d|22|9[245]))\d{6}|(?:11|2[13-7]|3[1-8]|4[157]|5[12457]|6[35-7])[2-57]\d{6}',
        '112345678',
        [],
        [7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['7'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[1-689]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['1973\d{5}', '197312345', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[1-9]\d{8})$)(?:(?:1973\d{5})$(*MARK:9)|(?=(?:(?:12[2-9]|602|8[12]\d|9(?:1\d|22|9[245]))\d{6}|(?:11|2[13-7]|3[1-8]|4[157]|5[12457]|6[35-7])[2-57]\d{6})$)(?:7(?:[0-25-8]\d|4[0-4])\d{6})$(*MARK:2)|(?:(?:12[2-9]|602|8[12]\d|9(?:1\d|22|9[245]))\d{6}|(?:11|2[13-7]|3[1-8]|4[157]|5[12457]|6[35-7])[2-57]\d{6})$(*MARK:0)|(?:7(?:[0-25-8]\d|4[0-4])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:7))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[1-689]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
