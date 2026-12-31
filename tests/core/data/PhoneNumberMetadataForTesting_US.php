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
class PhoneNumberMetadataForTesting_US extends PhoneMetadata
{
    protected const ID = 'US';
    protected const COUNTRY_CODE = 1;
    protected const NATIONAL_PREFIX = '1';
    protected const GENERAL_DESC = ['[13-689]\d{9}|2[0-35-9]\d{8}', null, [10], [7]];
    protected const MOBILE = ['[13-689]\d{9}|2[0-35-9]\d{8}', '1234567890', [], [7]];
    protected const PREMIUM_RATE = ['900\d{7}', '9004567890', [], []];
    protected const FIXED_LINE = ['[13-689]\d{9}|2[0-35-9]\d{8}', '1234567890', [], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', [], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', [], null, null, true],
    ];

    protected const TOLL_FREE = ['8(?:00|66|77|88)\d{7}', '8004567890', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['800\d{7}', '8004567890', [], []];
    protected const INTL_NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', [], null, null, true]];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:[13-689]\d{9}|2[0-35-9]\d{8})$)(?:(?:900\d{7})$(*MARK:4)|(?:8(?:00|66|77|88)\d{7})$(*MARK:3)|(?:[13-689]\d{9}|2[0-35-9]\d{8})$(*MARK:2))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?:(\d{3})(\d{4}))$(*MARK:0)|(?:(\d{3})(\d{3})(\d{4}))$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?:(\d{3})(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '1';
    protected ?string $internationalPrefix = '011';
    protected ?string $preferredExtnPrefix = ' extn. ';
    protected bool $mainCountryForCode = true;
    protected bool $mobileNumberPortableRegion = true;
    protected bool $sameMobileAndFixedLinePattern = true;
}
