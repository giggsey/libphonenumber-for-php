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
class PhoneNumberMetadata_BB extends PhoneMetadata
{
    protected const ID = 'BB';
    protected const COUNTRY_CODE = 1;
    protected const LEADING_DIGITS = '246';
    protected const NATIONAL_PREFIX = '1';
    protected const GENERAL_DESC = ['(?:246|[58]\d\d|900)\d{7}', null, [10], [7]];

    protected const MOBILE = [
        '246(?:(?:2(?:[3568]\d|4[0-57-9])|3(?:5[2-9]|6[0-6])|4(?:46|5\d)|69[5-7]|8(?:[2-5]\d|83))\d|52(?:1[147]|20))\d{3}',
        '2462501234',
        [],
        [7],
    ];

    protected const PREMIUM_RATE = ['(?:246976|900[2-9]\d\d)\d{4}', '9002123456', [], [7]];

    protected const FIXED_LINE = [
        '246521[0369]\d{3}|246(?:2(?:2[78]|7[0-4])|4(?:1[024-6]|2\d|3[2-9])|5(?:20|[34]\d|54|7[1-3])|6(?:2\d|38)|7[35]7|9(?:1[89]|63))\d{4}',
        '2464123456',
        [],
        [7],
    ];

    protected const TOLL_FREE = ['8(?:00|33|44|55|66|77|88)[2-9]\d{6}', '8002123456', [], []];
    protected const SHARED_COST = [];

    protected const PERSONAL_NUMBER = [
        '52(?:3(?:[2-46-9][02-9]\d|5(?:[02-46-9]\d|5[0-46-9]))|4(?:[2-478][02-9]\d|5(?:[034]\d|2[024-9]|5[0-46-9])|6(?:0[1-9]|[2-9]\d)|9(?:[05-9]\d|2[0-5]|49)))\d{4}|52[34][2-9]1[02-9]\d{4}|5(?:00|2[125-9]|3[23]|44|66|77|88)[2-9]\d{6}',
        '5002345678',
        [],
        [],
    ];

    protected const VOIP = ['24631\d{5}', '2463101234', [], [7]];
    protected const PAGER = [];

    protected const UAN = [
        '246(?:292|367|4(?:1[7-9]|3[01]|4[47-9]|67)|7(?:1[2-9]|2\d|3[016]|53))\d{4}',
        '2464301234',
        [],
        [7],
    ];

    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:(?:246|[58]\d\d|900)\d{7})$)(?:(?:(?:246976|900[2-9]\d\d)\d{4})$(*MARK:4)|(?:8(?:00|33|44|55|66|77|88)[2-9]\d{6})$(*MARK:3)|(?:24631\d{5})$(*MARK:6)|(?:52(?:3(?:[2-46-9][02-9]\d|5(?:[02-46-9]\d|5[0-46-9]))|4(?:[2-478][02-9]\d|5(?:[034]\d|2[024-9]|5[0-46-9])|6(?:0[1-9]|[2-9]\d)|9(?:[05-9]\d|2[0-5]|49)))\d{4}|52[34][2-9]1[02-9]\d{4}|5(?:00|2[125-9]|3[23]|44|66|77|88)[2-9]\d{6})$(*MARK:7)|(?:246(?:292|367|4(?:1[7-9]|3[01]|4[47-9]|67)|7(?:1[2-9]|2\d|3[016]|53))\d{4})$(*MARK:9)|(?=(?:246521[0369]\d{3}|246(?:2(?:2[78]|7[0-4])|4(?:1[024-6]|2\d|3[2-9])|5(?:20|[34]\d|54|7[1-3])|6(?:2\d|38)|7[35]7|9(?:1[89]|63))\d{4})$)(?:246(?:(?:2(?:[3568]\d|4[0-57-9])|3(?:5[2-9]|6[0-6])|4(?:46|5\d)|69[5-7]|8(?:[2-5]\d|83))\d|52(?:1[147]|20))\d{3})$(*MARK:2)|(?:246521[0369]\d{3}|246(?:2(?:2[78]|7[0-4])|4(?:1[024-6]|2\d|3[2-9])|5(?:20|[34]\d|54|7[1-3])|6(?:2\d|38)|7[35]7|9(?:1[89]|63))\d{4})$(*MARK:0)|(?:246(?:(?:2(?:[3568]\d|4[0-57-9])|3(?:5[2-9]|6[0-6])|4(?:46|5\d)|69[5-7]|8(?:[2-5]\d|83))\d|52(?:1[147]|20))\d{3})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '([2-9]\d{6})$|1';
    protected ?string $internationalPrefix = '011';
    protected ?string $nationalPrefixTransformRule = '246$1';
    protected bool $mobileNumberPortableRegion = true;
}
