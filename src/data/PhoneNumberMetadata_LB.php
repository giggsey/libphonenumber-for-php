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
class PhoneNumberMetadata_LB extends PhoneMetadata
{
    protected const ID = 'LB';
    protected const COUNTRY_CODE = 961;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[27-9]\d{7}|[13-9]\d{6}', null, [7, 8], []];
    protected const MOBILE = ['(?:(?:3|81)\d|7(?:[01]\d|6[013-9]|8[7-9]|9[0-4]))\d{5}', '71123456', [], []];
    protected const PREMIUM_RATE = ['9[01]\d{6}', '90123456', [8], []];

    protected const FIXED_LINE = [
        '7(?:62|8[0-6]|9[04-9])\d{4}|(?:[14-69]\d|2(?:[14-69]\d|[78][1-9])|7[2-57]|8[02-9])\d{5}',
        '1123456',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        [
            '(\d)(\d{3})(\d{3})',
            '$1 $2 $3',
            ['[13-69]|7(?:[2-57]|62|8[0-6]|9[04-9])|8[02-9]'],
            '0$1',
            null,
            false,
            '0$1 $2 $3',
        ],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[27-9]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = ['80\d{6}', '80123456', [8], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[27-9]\d{7}|[13-9]\d{6})$)(?:(?=(?:7(?:62|8[0-6]|9[04-9])\d{4}|(?:[14-69]\d|2(?:[14-69]\d|[78][1-9])|7[2-57]|8[02-9])\d{5})$)(?:(?:(?:3|81)\d|7(?:[01]\d|6[013-9]|8[7-9]|9[0-4]))\d{5})$(*MARK:2)|(?:7(?:62|8[0-6]|9[04-9])\d{4}|(?:[14-69]\d|2(?:[14-69]\d|[78][1-9])|7[2-57]|8[02-9])\d{5})$(*MARK:0)|(?:(?:(?:3|81)\d|7(?:[01]\d|6[013-9]|8[7-9]|9[0-4]))\d{5})$(*MARK:1))/',
        '/^(?=(?:[27-9]\d{7}|[13-9]\d{6})$)(?:(?:9[01]\d{6})$(*MARK:4)|(?:80\d{6})$(*MARK:5)|(?=(?:7(?:62|8[0-6]|9[04-9])\d{4}|(?:[14-69]\d|2(?:[14-69]\d|[78][1-9])|7[2-57]|8[02-9])\d{5})$)(?:(?:(?:3|81)\d|7(?:[01]\d|6[013-9]|8[7-9]|9[0-4]))\d{5})$(*MARK:2)|(?:7(?:62|8[0-6]|9[04-9])\d{4}|(?:[14-69]\d|2(?:[14-69]\d|[78][1-9])|7[2-57]|8[02-9])\d{5})$(*MARK:0)|(?:(?:(?:3|81)\d|7(?:[01]\d|6[013-9]|8[7-9]|9[0-4]))\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[13-69]|7(?:[2-57]|62|8[0-6]|9[04-9])|8[02-9]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[27-9]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
