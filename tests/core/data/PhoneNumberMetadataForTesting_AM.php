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
class PhoneNumberMetadataForTesting_AM extends PhoneMetadata
{
    protected const ID = 'AM';
    protected const COUNTRY_CODE = 374;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-9]\d{7}', null, [8], [5, 6]];
    protected const MOBILE = ['[1-9]\d{7}', '10123456', [], [5, 6]];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[1-9]\d{7}', '10123456', [], [5, 6]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [8 => '/^(?=(?:[1-9]\d{7})$)(?:(?:[1-9]\d{7})$(*MARK:2))/'];

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $sameMobileAndFixedLinePattern = true;
}
