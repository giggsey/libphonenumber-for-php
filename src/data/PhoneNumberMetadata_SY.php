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
class PhoneNumberMetadata_SY extends PhoneMetadata
{
    protected const ID = 'SY';
    protected const COUNTRY_CODE = 963;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-359]\d{8}|[1-5]\d{7}', null, [8, 9], [6, 7]];
    protected const MOBILE = ['(?:50|9[03-689])\d{7}', '944567890', [9], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:1(?:[1478]\d|[2356])|21\d|3(?:[13]\d|4)|4[134]|5[1-3])\d{6}|2[1-5]\d{6}',
        '112345678',
        [],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[1-4]|5[1-3]'], '0$1', null, true, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[59]'], '0$1', null, true, '0$1 $2 $3'],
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
        8 => '/^(?=(?:[1-359]\d{8}|[1-5]\d{7})$)(?:(?:(?:1(?:[1478]\d|[2356])|21\d|3(?:[13]\d|4)|4[134]|5[1-3])\d{6}|2[1-5]\d{6})$(*MARK:0))/',
        '/^(?=(?:[1-359]\d{8}|[1-5]\d{7})$)(?:(?=(?:(?:1(?:[1478]\d|[2356])|21\d|3(?:[13]\d|4)|4[134]|5[1-3])\d{6}|2[1-5]\d{6})$)(?:(?:50|9[03-689])\d{7})$(*MARK:2)|(?:(?:1(?:[1478]\d|[2356])|21\d|3(?:[13]\d|4)|4[134]|5[1-3])\d{6}|2[1-5]\d{6})$(*MARK:0)|(?:(?:50|9[03-689])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[1-4]|5[1-3]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:0)|(?=(?:[59]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
