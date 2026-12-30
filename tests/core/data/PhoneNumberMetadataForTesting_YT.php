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
class PhoneNumberMetadataForTesting_YT extends PhoneMetadata
{
    protected const ID = 'YT';
    protected const COUNTRY_CODE = 262;
    protected const LEADING_DIGITS = '269|639';
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[268]\d{8}', null, [9], []];
    protected const MOBILE = ['639\d{6}', '639123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2696[0-4]\d{4}', '269601234', [], []];
    protected const TOLL_FREE = ['80\d{7}', '801234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[268]\d{8})$)(?:(?:80\d{7})$(*MARK:3)|(?=(?:2696[0-4]\d{4})$)(?:639\d{6})$(*MARK:2)|(?:2696[0-4]\d{4})$(*MARK:0)|(?:639\d{6})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
