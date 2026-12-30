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
class PhoneNumberMetadata_ER extends PhoneMetadata
{
    protected const ID = 'ER';
    protected const COUNTRY_CODE = 291;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[178]\d{6}', null, [7], [6]];
    protected const MOBILE = ['(?:17[1-3]|7\d\d)\d{4}', '7123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:1(?:1[12568]|[24]0|55|6[146])|8\d\d)\d{4}', '8370362', [], [6]];
    protected const NUMBER_FORMAT = [['(\d)(\d{3})(\d{3})', '$1 $2 $3', ['[178]'], '0$1', null, false, '0$1 $2 $3']];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[178]\d{6})$)(?:(?=(?:(?:1(?:1[12568]|[24]0|55|6[146])|8\d\d)\d{4})$)(?:(?:17[1-3]|7\d\d)\d{4})$(*MARK:2)|(?:(?:1(?:1[12568]|[24]0|55|6[146])|8\d\d)\d{4})$(*MARK:0)|(?:(?:17[1-3]|7\d\d)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[178]))(?:(\d)(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
