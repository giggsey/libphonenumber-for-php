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
class PhoneNumberMetadata_SS extends PhoneMetadata
{
    protected const ID = 'SS';
    protected const COUNTRY_CODE = 211;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[19]\d{8}', null, [9], []];
    protected const MOBILE = ['(?:12|9[1257-9])\d{7}', '977123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['1[89]\d{7}', '181234567', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[19]'], '0$1', null, false, '0$1 $2 $3']];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[19]\d{8})$)(?:(?=(?:1[89]\d{7})$)(?:(?:12|9[1257-9])\d{7})$(*MARK:2)|(?:1[89]\d{7})$(*MARK:0)|(?:(?:12|9[1257-9])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[19]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
