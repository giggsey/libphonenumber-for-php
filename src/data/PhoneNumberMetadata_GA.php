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
class PhoneNumberMetadata_GA extends PhoneMetadata
{
    protected const ID = 'GA';
    protected const COUNTRY_CODE = 241;
    protected const GENERAL_DESC = ['(?:[067]\d|11)\d{6}|[2-7]\d{6}', null, [7, 8], []];
    protected const MOBILE = ['(?:(?:0[2-7]|7[467])\d|6(?:0[0-4]|10|[256]\d))\d{5}|[2-7]\d{6}', '06031234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[01]1\d{6}', '01441234', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[2-7]'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['0'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['11|[67]'], '0$1', null, false, '0$1 $2 $3 $4'],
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
        7 => '/^(?=(?:(?:[067]\d|11)\d{6}|[2-7]\d{6})$)(?:(?:(?:(?:0[2-7]|7[467])\d|6(?:0[0-4]|10|[256]\d))\d{5}|[2-7]\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:[067]\d|11)\d{6}|[2-7]\d{6})$)(?:(?=(?:[01]1\d{6})$)(?:(?:(?:0[2-7]|7[467])\d|6(?:0[0-4]|10|[256]\d))\d{5}|[2-7]\d{6})$(*MARK:2)|(?:[01]1\d{6})$(*MARK:0)|(?:(?:(?:0[2-7]|7[467])\d|6(?:0[0-4]|10|[256]\d))\d{5}|[2-7]\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-7]))(?:(\d)(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:0))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:11|[67]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0(11\d{6}|60\d{6}|61\d{6}|6[256]\d{6}|7[467]\d{6})';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '$1';
}
