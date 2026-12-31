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
class PhoneNumberMetadata_SL extends PhoneMetadata
{
    protected const ID = 'SL';
    protected const COUNTRY_CODE = 232;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[237-9]\d|66)\d{6}', null, [8], [6]];
    protected const MOBILE = ['(?:25|3[0-5]|66|7\d|8[08]|9[09])\d{6}', '25123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['22[2-4][2-9]\d{4}', '22221234', [], [6]];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{6})', '$1 $2', ['[236-9]'], '(0$1)', null, false, '(0$1) $2']];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[237-9]\d|66)\d{6})$)(?:(?=(?:22[2-4][2-9]\d{4})$)(?:(?:25|3[0-5]|66|7\d|8[08]|9[09])\d{6})$(*MARK:2)|(?:22[2-4][2-9]\d{4})$(*MARK:0)|(?:(?:25|3[0-5]|66|7\d|8[08]|9[09])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[236-9]))(?:(\d{2})(\d{6}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
