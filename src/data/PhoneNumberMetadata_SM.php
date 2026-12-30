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
class PhoneNumberMetadata_SM extends PhoneMetadata
{
    protected const ID = 'SM';
    protected const COUNTRY_CODE = 378;
    protected const GENERAL_DESC = ['(?:0549|[5-7]\d)\d{6}', null, [8, 10], [6]];
    protected const MOBILE = ['6[16]\d{6}', '66661212', [8], []];
    protected const PREMIUM_RATE = ['7[178]\d{6}', '71123456', [8], []];
    protected const FIXED_LINE = ['0549(?:8[0157-9]|9\d)\d{4}', '0549886377', [10], [6]];

    protected const NUMBER_FORMAT = [
        ['(\d{6})', '$1', ['[89]'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[5-7]'], null, null, false],
        ['(\d{4})(\d{6})', '$1 $2', ['0'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['5[158]\d{6}', '58001110', [8], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[5-7]'], null, null, false],
        ['(\d{4})(\d{6})', '$1 $2', ['0'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:0549|[5-7]\d)\d{6})$)(?:(?:7[178]\d{6})$(*MARK:4)|(?:5[158]\d{6})$(*MARK:6)|(?:6[16]\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:(?:0549|[5-7]\d)\d{6})$)(?:(?:0549(?:8[0157-9]|9\d)\d{4})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]))(?:(\d{6}))$(*MARK:0)|(?=(?:[5-7]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:0))(?:(\d{4})(\d{6}))$(*MARK:2))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[5-7]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:0))(?:(\d{4})(\d{6}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '([89]\d{5})$';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '0549$1';
}
