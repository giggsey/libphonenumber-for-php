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
class PhoneNumberMetadata_MG extends PhoneMetadata
{
    protected const ID = 'MG';
    protected const COUNTRY_CODE = 261;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[23]\d{8}', null, [9], [7]];
    protected const MOBILE = ['3[2-9]\d{7}', '321234567', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '2072[29]\d{4}|20(?:2\d|4[47]|5[3467]|6[279]|7[356]|8[268]|9[2457])\d{5}',
        '202123456',
        [],
        [7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{3})(\d{2})', '$1 $2 $3 $4', ['[23]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['22\d{7}', '221234567', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[23]\d{8})$)(?:(?:22\d{7})$(*MARK:6)|(?=(?:2072[29]\d{4}|20(?:2\d|4[47]|5[3467]|6[279]|7[356]|8[268]|9[2457])\d{5})$)(?:3[2-9]\d{7})$(*MARK:2)|(?:2072[29]\d{4}|20(?:2\d|4[47]|5[3467]|6[279]|7[356]|8[268]|9[2457])\d{5})$(*MARK:0)|(?:3[2-9]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[23]))(?:(\d{2})(\d{2})(\d{3})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '([24-9]\d{6})$|0';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '20$1';
}
