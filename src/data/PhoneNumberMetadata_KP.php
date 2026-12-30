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
class PhoneNumberMetadata_KP extends PhoneMetadata
{
    protected const ID = 'KP';
    protected const COUNTRY_CODE = 850;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['85\d{6}|(?:19\d|[2-7])\d{7}', null, [8, 10], [6, 7]];
    protected const MOBILE = ['19[1-3]\d{7}', '1921234567', [10], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:(?:195|2)\d|3[19]|4[159]|5[37]|6[17]|7[39]|85)\d{6}', '21234567', [], [6, 7]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['8'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['[2-7]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['1'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['238[02-9]\d{4}|2(?:[0-24-9]\d|3[0-79])\d{5}', null, [8], []];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:85\d{6}|(?:19\d|[2-7])\d{7})$)(?:(?:(?:(?:195|2)\d|3[19]|4[159]|5[37]|6[17]|7[39]|85)\d{6})$(*MARK:0))/',
        10 => '/^(?=(?:85\d{6}|(?:19\d|[2-7])\d{7})$)(?:(?=(?:(?:(?:195|2)\d|3[19]|4[159]|5[37]|6[17]|7[39]|85)\d{6})$)(?:19[1-3]\d{7})$(*MARK:2)|(?:(?:(?:195|2)\d|3[19]|4[159]|5[37]|6[17]|7[39]|85)\d{6})$(*MARK:0)|(?:19[1-3]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:8))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[2-7]))(?:(\d)(\d{3})(\d{4}))$(*MARK:1)|(?=(?:1))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00|99';
}
