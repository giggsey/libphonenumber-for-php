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
class PhoneNumberMetadata_NF extends PhoneMetadata
{
    protected const ID = 'NF';
    protected const COUNTRY_CODE = 672;
    protected const GENERAL_DESC = ['[13]\d{5}', null, [6], [5]];
    protected const MOBILE = ['(?:14|3[58])\d{4}', '381234', [], [5]];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:1(?:06|17|28|39)|3[0-2]\d)\d{3}', '106609', [], [5]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})', '$1 $2', ['1[0-3]'], null, null, false],
        ['(\d)(\d{5})', '$1 $2', ['[13]'], null, null, false],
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
        6 => '/^(?=(?:[13]\d{5})$)(?:(?=(?:(?:1(?:06|17|28|39)|3[0-2]\d)\d{3})$)(?:(?:14|3[58])\d{4})$(*MARK:2)|(?:(?:1(?:06|17|28|39)|3[0-2]\d)\d{3})$(*MARK:0)|(?:(?:14|3[58])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:1[0-3]))(?:(\d{2})(\d{4}))$(*MARK:0)|(?=(?:[13]))(?:(\d)(\d{5}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '([0-258]\d{4})$';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '3$1';
}
