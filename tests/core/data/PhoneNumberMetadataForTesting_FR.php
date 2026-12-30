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
class PhoneNumberMetadataForTesting_FR extends PhoneMetadata
{
    protected const ID = 'FR';
    protected const COUNTRY_CODE = 33;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['3\d{6}', null, [7], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['3\d{6}', '3123456', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['3'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [7 => '/^(?=(?:3\d{6})$)(?:(?:3\d{6})$(*MARK:0))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:3))(?:(\d)(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
