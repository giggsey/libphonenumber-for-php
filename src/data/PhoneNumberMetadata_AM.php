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
class PhoneNumberMetadata_AM extends PhoneMetadata
{
    protected const ID = 'AM';
    protected const COUNTRY_CODE = 374;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[1-489]\d|55|60|77)\d{6}', null, [8], [5, 6]];
    protected const MOBILE = ['(?:33|4[1349]|55|77|88|9[13-9])\d{6}', '77123456', [], []];
    protected const PREMIUM_RATE = ['90[016]\d{5}', '90012345', [], []];

    protected const FIXED_LINE = [
        '(?:(?:1[0-25]|47)\d|2(?:2[2-46]|3[1-8]|4[2-69]|5[2-7]|6[1-9]|8[1-7])|3[12]2)\d{5}',
        '10123456',
        [],
        [5, 6],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{3})', '$1 $2 $3', ['[89]0'], '0 $1', null, false, '0 $1 $2 $3'],
        ['(\d{3})(\d{5})', '$1 $2', ['2|3[12]'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d{2})(\d{6})', '$1 $2', ['1|47'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d{2})(\d{6})', '$1 $2', ['[3-9]'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['800\d{5}', '80012345', [], []];
    protected const SHARED_COST = ['80[1-4]\d{5}', '80112345', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['60(?:2[78]|3[5-9]|4[02-9]|5[0-46-9]|[6-8]\d|9[0-2])\d{4}', '60271234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[1-489]\d|55|60|77)\d{6})$)(?:(?:90[016]\d{5})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?:80[1-4]\d{5})$(*MARK:5)|(?:60(?:2[78]|3[5-9]|4[02-9]|5[0-46-9]|[6-8]\d|9[0-2])\d{4})$(*MARK:6)|(?=(?:(?:(?:1[0-25]|47)\d|2(?:2[2-46]|3[1-8]|4[2-69]|5[2-7]|6[1-9]|8[1-7])|3[12]2)\d{5})$)(?:(?:33|4[1349]|55|77|88|9[13-9])\d{6})$(*MARK:2)|(?:(?:(?:1[0-25]|47)\d|2(?:2[2-46]|3[1-8]|4[2-69]|5[2-7]|6[1-9]|8[1-7])|3[12]2)\d{5})$(*MARK:0)|(?:(?:33|4[1349]|55|77|88|9[13-9])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]0))(?:(\d{3})(\d{2})(\d{3}))$(*MARK:0)|(?=(?:2|3[12]))(?:(\d{3})(\d{5}))$(*MARK:1)|(?=(?:1|47))(?:(\d{2})(\d{6}))$(*MARK:2)|(?=(?:[3-9]))(?:(\d{2})(\d{6}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
