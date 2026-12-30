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
class PhoneNumberMetadata_BA extends PhoneMetadata
{
    protected const ID = 'BA';
    protected const COUNTRY_CODE = 387;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['6\d{8}|(?:[35689]\d|49|70)\d{6}', null, [8, 9], [6]];
    protected const MOBILE = ['6040\d{5}|6(?:03|[1-356]|44|7\d)\d{6}', '61123456', [], []];
    protected const PREMIUM_RATE = ['9[0246]\d{6}', '90123456', [8], []];

    protected const FIXED_LINE = [
        '(?:3(?:[05-79][2-9]|1[4579]|[23][24-9]|4[2-4689]|8[2457-9])|49[2-579]|5(?:0[2-49]|[13][2-9]|[268][2-4679]|4[4689]|5[2-79]|7[2-69]|9[2-4689]))\d{5}',
        '30212345',
        [8],
        [6],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})', '$1-$2', ['[2-9]'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['6[1-3]|[7-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2-$3', ['[3-5]|6[56]'], '0$1', null, false, '0$1 $2-$3'],
        ['(\d{2})(\d{2})(\d{2})(\d{3})', '$1 $2 $3 $4', ['6'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['8[08]\d{6}', '80123456', [8], []];
    protected const SHARED_COST = ['8[12]\d{6}', '82123456', [8], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['703[235]0\d{3}|70(?:2[0-5]|3[0146]|[56]0)\d{4}', '70341234', [8], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['6[1-3]|[7-9]'], '0$1', null, false],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2-$3', ['[3-5]|6[56]'], '0$1', null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{3})', '$1 $2 $3 $4', ['6'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:6\d{8}|(?:[35689]\d|49|70)\d{6})$)(?:(?:9[0246]\d{6})$(*MARK:4)|(?:8[08]\d{6})$(*MARK:3)|(?:8[12]\d{6})$(*MARK:5)|(?:703[235]0\d{3}|70(?:2[0-5]|3[0146]|[56]0)\d{4})$(*MARK:9)|(?=(?:(?:3(?:[05-79][2-9]|1[4579]|[23][24-9]|4[2-4689]|8[2457-9])|49[2-579]|5(?:0[2-49]|[13][2-9]|[268][2-4679]|4[4689]|5[2-79]|7[2-69]|9[2-4689]))\d{5})$)(?:6040\d{5}|6(?:03|[1-356]|44|7\d)\d{6})$(*MARK:2)|(?:(?:3(?:[05-79][2-9]|1[4579]|[23][24-9]|4[2-4689]|8[2457-9])|49[2-579]|5(?:0[2-49]|[13][2-9]|[268][2-4679]|4[4689]|5[2-79]|7[2-69]|9[2-4689]))\d{5})$(*MARK:0)|(?:6040\d{5}|6(?:03|[1-356]|44|7\d)\d{6})$(*MARK:1))/',
        '/^(?=(?:6\d{8}|(?:[35689]\d|49|70)\d{6})$)(?:(?:6040\d{5}|6(?:03|[1-356]|44|7\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-9]))(?:(\d{3})(\d{3}))$(*MARK:0)|(?=(?:6[1-3]|[7-9]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[3-5]|6[56]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:6))(?:(\d{2})(\d{2})(\d{2})(\d{3}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:6[1-3]|[7-9]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[3-5]|6[56]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:6))(?:(\d{2})(\d{2})(\d{2})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
