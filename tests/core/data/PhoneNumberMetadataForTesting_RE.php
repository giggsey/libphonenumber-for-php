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
class PhoneNumberMetadataForTesting_RE extends PhoneMetadata
{
    protected const ID = 'RE';
    protected const COUNTRY_CODE = 262;
    protected const LEADING_DIGITS = '262|6(?:9[23]|47)|8';
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[268]\d{8}', null, [9], []];
    protected const MOBILE = ['6(?:9[23]|47)\d{6}', '692123456', [], []];
    protected const PREMIUM_RATE = ['8(?:1[01]|2[0156]|84|9[0-37-9])\d{6}', '810123456', [], []];
    protected const FIXED_LINE = ['262\d{6}', '262161234', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', [], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80\d{7}', '801234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[268]\d{8})$)(?:(?:8(?:1[01]|2[0156]|84|9[0-37-9])\d{6})$(*MARK:4)|(?:80\d{7})$(*MARK:3)|(?=(?:262\d{6})$)(?:6(?:9[23]|47)\d{6})$(*MARK:2)|(?:262\d{6})$(*MARK:0)|(?:6(?:9[23]|47)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
