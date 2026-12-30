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
class PhoneNumberMetadataForTesting_TA extends PhoneMetadata
{
    protected const ID = 'TA';
    protected const COUNTRY_CODE = 290;
    protected const GENERAL_DESC = ['8\d{3,7}', null, [4, 6, 8], []];
    protected const MOBILE = ['8\d{3}', '8123', [4], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['8\d{5}', '812345', [6], []];
    protected const TOLL_FREE = ['8\d{7}', '81234567', [8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:8\d{3,7})$)(?:(?:8\d{3})$(*MARK:1))/',
        6 => '/^(?=(?:8\d{3,7})$)(?:(?:8\d{5})$(*MARK:0))/',
        8 => '/^(?=(?:8\d{3,7})$)(?:(?:8\d{7})$(*MARK:3))/',
    ];

    protected ?string $internationalPrefix = '00';
}
