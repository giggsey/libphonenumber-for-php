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
class PhoneNumberMetadata_RW extends PhoneMetadata
{
    protected const ID = 'RW';
    protected const COUNTRY_CODE = 250;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:06|[27]\d\d|[89]00)\d{6}', null, [8, 9], []];
    protected const MOBILE = ['7[237-9]\d{7}', '720123456', [9], []];
    protected const PREMIUM_RATE = ['900\d{6}', '900123456', [9], []];
    protected const FIXED_LINE = ['(?:06|2[23568]\d)\d{6}', '250123456', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['0'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['2'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[7-9]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:06|[27]\d\d|[89]00)\d{6})$)(?:(?:(?:06|2[23568]\d)\d{6})$(*MARK:0))/',
        '/^(?=(?:(?:06|[27]\d\d|[89]00)\d{6})$)(?:(?:900\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?=(?:(?:06|2[23568]\d)\d{6})$)(?:7[237-9]\d{7})$(*MARK:2)|(?:(?:06|2[23568]\d)\d{6})$(*MARK:0)|(?:7[237-9]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:0))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:2))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[7-9]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
