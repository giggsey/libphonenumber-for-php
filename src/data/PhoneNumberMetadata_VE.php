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
class PhoneNumberMetadata_VE extends PhoneMetadata
{
    protected const ID = 'VE';
    protected const COUNTRY_CODE = 58;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[68]00\d{7}|(?:[24]\d|[59]0)\d{8}', null, [10], [7]];
    protected const MOBILE = ['4(?:1[24-8]|2[246])\d{7}', '4121234567', [], []];
    protected const PREMIUM_RATE = ['90[01]\d{7}', '9001234567', [], []];
    protected const FIXED_LINE = ['(?:2(?:12|3[457-9]|[467]\d|[58][1-9]|9[1-6])|[4-6]00)\d{7}', '2121234567', [], [7]];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{7})', '$1-$2', ['[24-689]'], '0$1', '$CC $1', false, '0$1-$2']];
    protected const TOLL_FREE = ['800\d{7}', '8001234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['501\d{7}', '5010123456', [], [7]];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:[68]00\d{7}|(?:[24]\d|[59]0)\d{8})$)(?:(?:90[01]\d{7})$(*MARK:4)|(?:800\d{7})$(*MARK:3)|(?:501\d{7})$(*MARK:9)|(?=(?:(?:2(?:12|3[457-9]|[467]\d|[58][1-9]|9[1-6])|[4-6]00)\d{7})$)(?:4(?:1[24-8]|2[246])\d{7})$(*MARK:2)|(?:(?:2(?:12|3[457-9]|[467]\d|[58][1-9]|9[1-6])|[4-6]00)\d{7})$(*MARK:0)|(?:4(?:1[24-8]|2[246])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[24-689]))(?:(\d{3})(\d{7}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
