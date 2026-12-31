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
class PhoneNumberMetadata_MW extends PhoneMetadata
{
    protected const ID = 'MW';
    protected const COUNTRY_CODE = 265;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[1289]\d|31|77)\d{7}|1\d{6}', null, [7, 9], []];
    protected const MOBILE = ['111\d{6}|(?:2[12]|31|77|[89][89])\d{7}', '991234567', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['1[2-9]\d{5}', '1234567', [7], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['1[2-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[1-37-9]'], '0$1', null, false, '0$1 $2 $3 $4'],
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
        7 => '/^(?=(?:(?:[1289]\d|31|77)\d{7}|1\d{6})$)(?:(?:1[2-9]\d{5})$(*MARK:0))/',
        9 => '/^(?=(?:(?:[1289]\d|31|77)\d{7}|1\d{6})$)(?:(?:111\d{6}|(?:2[12]|31|77|[89][89])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1[2-9]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[1-37-9]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
