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
class PhoneNumberMetadataForTesting_RU extends PhoneMetadata
{
    protected const ID = 'RU';
    protected const COUNTRY_CODE = 7;
    protected const NATIONAL_PREFIX = '8';
    protected const GENERAL_DESC = ['[347-9]\d{9}', null, [10], []];
    protected const MOBILE = ['9\d{9}', '9123456789', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[348]\d{9}', '3011234567', [], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:[347-9]\d{9})$)(?:(?=(?:[348]\d{9})$)(?:9\d{9})$(*MARK:2)|(?:[348]\d{9})$(*MARK:0)|(?:9\d{9})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '8';
    protected ?string $internationalPrefix = '810';
}
