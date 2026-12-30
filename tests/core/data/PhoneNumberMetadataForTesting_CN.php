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
class PhoneNumberMetadataForTesting_CN extends PhoneMetadata
{
    protected const ID = 'CN';
    protected const COUNTRY_CODE = 86;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-7]\d{6,11}|8[0-357-9]\d{6,9}|9\d{7,10}', null, [11], []];
    protected const MOBILE = ['1(?:[38]\d|4[57]|5[0-35-9]|7[0136-8])\d{8}', '13123456789', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[2-9]\d{10}', '91234567', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{5,6})', '$1 $2', ['[3-9]', '[3-9]\d{2}[19]', '[3-9]\d{2}(?:10|95)'], '0$1', '$CC $1', false, '0$1 $2'],
        ['(\d{3})(\d{8})', '$1 $2', ['1'], '$1', null, false, '$1 $2'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        11 => '/^(?=(?:[1-7]\d{6,11}|8[0-357-9]\d{6,9}|9\d{7,10})$)(?:(?=(?:[2-9]\d{10})$)(?:1(?:[38]\d|4[57]|5[0-35-9]|7[0136-8])\d{8})$(*MARK:2)|(?:[2-9]\d{10})$(*MARK:0)|(?:1(?:[38]\d|4[57]|5[0-35-9]|7[0136-8])\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[3-9]\d{2}(?:10|95)))(?:(\d{3})(\d{5,6}))$(*MARK:0)|(?=(?:1))(?:(\d{3})(\d{8}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
