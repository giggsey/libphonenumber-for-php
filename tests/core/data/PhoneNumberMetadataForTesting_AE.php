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
class PhoneNumberMetadataForTesting_AE extends PhoneMetadata
{
    protected const ID = 'AE';
    protected const COUNTRY_CODE = 971;
    protected const GENERAL_DESC = ['[1-9]\d{8}', null, [9], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['600\d{6}', '600123456', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [9 => '/^(?=(?:[1-9]\d{8})$)(?:(?:600\d{6})$(*MARK:9))/'];

    protected ?string $internationalPrefix = '00';
    protected bool $sameMobileAndFixedLinePattern = true;
}
