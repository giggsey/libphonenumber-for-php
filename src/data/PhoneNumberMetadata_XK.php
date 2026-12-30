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
class PhoneNumberMetadata_XK extends PhoneMetadata
{
    protected const ID = 'XK';
    protected const COUNTRY_CODE = 383;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5}', null, [8, 9, 10, 11, 12], []];
    protected const MOBILE = ['4[3-9]\d{6}', '43201234', [8], []];
    protected const PREMIUM_RATE = ['900\d{5}', '90001234', [8], []];
    protected const FIXED_LINE = ['38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5})', '28012345', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{5})', '$1 $2', ['[89]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[2-4]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['2|39'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{7,10})', '$1 $2', ['3'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800\d{5}', '80001234', [8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5})$)(?:(?:900\d{5})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?=(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$)(?:4[3-9]\d{6})$(*MARK:2)|(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$(*MARK:0)|(?:4[3-9]\d{6})$(*MARK:1))/',
        '/^(?=(?:2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5})$)(?:(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$(*MARK:0))/',
        '/^(?=(?:2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5})$)(?:(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$(*MARK:0))/',
        '/^(?=(?:2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5})$)(?:(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$(*MARK:0))/',
        '/^(?=(?:2\d{7,8}|3\d{7,11}|(?:4\d\d|[89]00)\d{5})$)(?:(?:38\d{6,10}|(?:2[89]|39)(?:0\d{5,6}|[1-9]\d{5}))$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]))(?:(\d{3})(\d{5}))$(*MARK:0)|(?=(?:[2-4]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:2|39))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:3))(?:(\d{2})(\d{7,10}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
