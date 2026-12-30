<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadata_EH extends PhoneMetadata
{
    protected const ID = 'EH';
    protected const COUNTRY_CODE = 212;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[5-8]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6}', '650123456', [], []];
    protected const PREMIUM_RATE = ['89\d{7}', '891234567', [], []];
    protected const FIXED_LINE = ['528[89]\d{5}', '528812345', [], []];
    protected const TOLL_FREE = ['80[0-7]\d{6}', '801234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:592(?:4[0-2]|93)|80[89]\d\d)\d{4}', '592401234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[5-8]\d{8})$)(?:(?:89\d{7})$(*MARK:4)|(?:80[0-7]\d{6})$(*MARK:3)|(?:(?:592(?:4[0-2]|93)|80[89]\d\d)\d{4})$(*MARK:6)|(?=(?:528[89]\d{5})$)(?:(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6})$(*MARK:2)|(?:528[89]\d{5})$(*MARK:0)|(?:(?:6(?:[0-79]\d|8[0-247-9])|7(?:[016-8]\d|2[0-8]|3[01]|5[0-5]))\d{6})$(*MARK:1))/',
    ];

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
