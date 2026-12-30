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
class PhoneNumberMetadata_SD extends PhoneMetadata
{
    protected const ID = 'SD';
    protected const COUNTRY_CODE = 249;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[19]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:1[0-2]|9[0-3569])\d{7}', '911231234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['1(?:5\d|8[35-7])\d{6}', '153123456', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[19]'], '0$1', null, false, '0$1 $2 $3']];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[19]\d{8})$)(?:(?=(?:1(?:5\d|8[35-7])\d{6})$)(?:(?:1[0-2]|9[0-3569])\d{7})$(*MARK:2)|(?:1(?:5\d|8[35-7])\d{6})$(*MARK:0)|(?:(?:1[0-2]|9[0-3569])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[19]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
