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
class PhoneNumberMetadata_AS extends PhoneMetadata
{
    protected const ID = 'AS';
    protected const COUNTRY_CODE = 1;
    protected const LEADING_DIGITS = '684';
    protected const NATIONAL_PREFIX = '1';
    protected const GENERAL_DESC = ['(?:[58]\d\d|684|900)\d{7}', null, [10], [7]];
    protected const MOBILE = ['684(?:2(?:48|5[2468]|7[246])|7(?:3[13]|70|82))\d{4}', '6847331234', [], [7]];
    protected const PREMIUM_RATE = ['900[2-9]\d{6}', '9002123456', [], []];
    protected const FIXED_LINE = ['684(?:274|6(?:22|33|44|55|77|88|9[19]))\d{4}', '6846221234', [], [7]];
    protected const TOLL_FREE = ['8(?:00|33|44|55|66|77|88)[2-9]\d{6}', '8002123456', [], []];
    protected const SHARED_COST = [];

    protected const PERSONAL_NUMBER = [
        '52(?:3(?:[2-46-9][02-9]\d|5(?:[02-46-9]\d|5[0-46-9]))|4(?:[2-478][02-9]\d|5(?:[034]\d|2[024-9]|5[0-46-9])|6(?:0[1-9]|[2-9]\d)|9(?:[05-9]\d|2[0-5]|49)))\d{4}|52[34][2-9]1[02-9]\d{4}|5(?:00|2[125-9]|3[23]|44|66|77|88)[2-9]\d{6}',
        '5002345678',
        [],
        [],
    ];

    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:(?:[58]\d\d|684|900)\d{7})$)(?:(?:900[2-9]\d{6})$(*MARK:4)|(?:8(?:00|33|44|55|66|77|88)[2-9]\d{6})$(*MARK:3)|(?:52(?:3(?:[2-46-9][02-9]\d|5(?:[02-46-9]\d|5[0-46-9]))|4(?:[2-478][02-9]\d|5(?:[034]\d|2[024-9]|5[0-46-9])|6(?:0[1-9]|[2-9]\d)|9(?:[05-9]\d|2[0-5]|49)))\d{4}|52[34][2-9]1[02-9]\d{4}|5(?:00|2[125-9]|3[23]|44|66|77|88)[2-9]\d{6})$(*MARK:7)|(?=(?:684(?:274|6(?:22|33|44|55|77|88|9[19]))\d{4})$)(?:684(?:2(?:48|5[2468]|7[246])|7(?:3[13]|70|82))\d{4})$(*MARK:2)|(?:684(?:274|6(?:22|33|44|55|77|88|9[19]))\d{4})$(*MARK:0)|(?:684(?:2(?:48|5[2468]|7[246])|7(?:3[13]|70|82))\d{4})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '([267]\d{6})$|1';
    protected ?string $internationalPrefix = '011';
    protected ?string $nationalPrefixTransformRule = '684$1';
}
