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
class PhoneNumberMetadata_IQ extends PhoneMetadata
{
    protected const ID = 'IQ';
    protected const COUNTRY_CODE = 964;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:1|7\d\d)\d{7}|[2-6]\d{7,8}', null, [8, 9, 10], [6, 7]];
    protected const MOBILE = ['7[3-9]\d{8}', '7912345678', [10], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['1\d{7}|(?:2[13-5]|3[02367]|4[023]|5[03]|6[026])\d{6,7}', '12345678', [8, 9], [6, 7]];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['1'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[2-6]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['7'], '0$1', null, false, '0$1 $2 $3'],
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
        8 => '/^(?=(?:(?:1|7\d\d)\d{7}|[2-6]\d{7,8})$)(?:(?:1\d{7}|(?:2[13-5]|3[02367]|4[023]|5[03]|6[026])\d{6,7})$(*MARK:0))/',
        '/^(?=(?:(?:1|7\d\d)\d{7}|[2-6]\d{7,8})$)(?:(?:1\d{7}|(?:2[13-5]|3[02367]|4[023]|5[03]|6[026])\d{6,7})$(*MARK:0))/',
        '/^(?=(?:(?:1|7\d\d)\d{7}|[2-6]\d{7,8})$)(?:(?:7[3-9]\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:1))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[2-6]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:1)|(?=(?:7))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
