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
class PhoneNumberMetadataForTesting_AO extends PhoneMetadata
{
    protected const ID = 'AO';
    protected const COUNTRY_CODE = 244;
    protected const NATIONAL_PREFIX = '0~0';
    protected const GENERAL_DESC = ['[29]\d{8}', null, [9], []];
    protected const MOBILE = ['9[1-3]\d{7}', '923123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2\d(?:[26-9]\d|\d[26-9])\d{5}', '222123456', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', [], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[29]\d{8})$)(?:(?=(?:2\d(?:[26-9]\d|\d[26-9])\d{5})$)(?:9[1-3]\d{7})$(*MARK:2)|(?:2\d(?:[26-9]\d|\d[26-9])\d{5})$(*MARK:0)|(?:9[1-3]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0~0';
    protected ?string $internationalPrefix = '00';
}
