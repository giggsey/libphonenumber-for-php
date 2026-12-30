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
class PhoneNumberMetadata_MH extends PhoneMetadata
{
    protected const ID = 'MH';
    protected const COUNTRY_CODE = 692;
    protected const NATIONAL_PREFIX = '1';
    protected const GENERAL_DESC = ['329\d{4}|(?:[256]\d|45)\d{5}', null, [7], []];
    protected const MOBILE = ['(?:(?:23|54)5|329|45[35-8])\d{4}', '2351234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:247|528|625)\d{4}', '2471234', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1-$2', ['[2-6]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['635\d{4}', '6351234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:329\d{4}|(?:[256]\d|45)\d{5})$)(?:(?:635\d{4})$(*MARK:6)|(?=(?:(?:247|528|625)\d{4})$)(?:(?:(?:23|54)5|329|45[35-8])\d{4})$(*MARK:2)|(?:(?:247|528|625)\d{4})$(*MARK:0)|(?:(?:(?:23|54)5|329|45[35-8])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-6]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '1';
    protected ?string $internationalPrefix = '011';
}
