<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_BS extends PhoneMetadata
{
    protected const ID = 'BS';
    protected const COUNTRY_CODE = 1;
    protected const NATIONAL_PREFIX = '1';
    protected const GENERAL_DESC = ['(242|8(00|66|77|88)|900)\d{7}', null, [10], [7]];
    protected const MOBILE = ['242(357|359|457|557)\d{4}', '2423577890', [], []];
    protected const PREMIUM_RATE = ['900\d{7}', '9001234567', [], []];

    protected const FIXED_LINE = [
        '242(?:3(?:02|[236][1-9]|4[0-24-9]|5[0-68]|7[3-57]|9[2-5])|4(?:2[237]|51|64|77)|502|636|702)\d{4}',
        '2425027890',
        [],
        [7],
    ];

    protected const TOLL_FREE = ['8(00|66|77|88)\d{7}', '8001234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:(242|8(00|66|77|88)|900)\d{7})$)(?:(?:900\d{7})$(*MARK:4)|(?:8(00|66|77|88)\d{7})$(*MARK:3)|(?=(?:242(?:3(?:02|[236][1-9]|4[0-24-9]|5[0-68]|7[3-57]|9[2-5])|4(?:2[237]|51|64|77)|502|636|702)\d{4})$)(?:242(357|359|457|557)\d{4})$(*MARK:2)|(?:242(?:3(?:02|[236][1-9]|4[0-24-9]|5[0-68]|7[3-57]|9[2-5])|4(?:2[237]|51|64|77)|502|636|702)\d{4})$(*MARK:0)|(?:242(357|359|457|557)\d{4})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '1';
    protected ?string $internationalPrefix = '011';
}
