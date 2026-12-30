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
class PhoneNumberMetadataForTesting_BB extends PhoneMetadata
{
    protected const ID = 'BB';
    protected const COUNTRY_CODE = 1;
    protected const GENERAL_DESC = ['246\d{7}', null, [10], [7]];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['246\d{7}', '2464567890', [], [7]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [10 => '/^(?=(?:246\d{7})$)(?:(?:246\d{7})$(*MARK:0))/'];

    protected ?string $internationalPrefix = '011';
}
