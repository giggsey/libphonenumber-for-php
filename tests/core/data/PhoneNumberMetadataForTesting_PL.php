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
class PhoneNumberMetadataForTesting_PL extends PhoneMetadata
{
    protected const ID = 'PL';
    protected const COUNTRY_CODE = 48;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-9]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:5[01]|6[069]|7[289]|88)\d{7}', '501234567', [], []];
    protected const PREMIUM_RATE = ['70\d{7}', '701234567', [], []];
    protected const FIXED_LINE = [];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', [], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[1-9]\d{8})$)(?:(?:70\d{7})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:(?:5[01]|6[069]|7[289]|88)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
