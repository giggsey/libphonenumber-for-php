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
class PhoneNumberMetadata_SH extends PhoneMetadata
{
    protected const ID = 'SH';
    protected const COUNTRY_CODE = 290;
    protected const LEADING_DIGITS = '[2569]';
    protected const GENERAL_DESC = ['(?:[2569]\d|8)\d{3}', null, [4, 5], []];
    protected const MOBILE = ['[569]\d{4}', '51234', [5], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:[0-57-9]\d|6[4-9])\d\d', '22158', [], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['262\d\d', '26212', [5], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:(?:[2569]\d|8)\d{3})$)(?:(?:2(?:[0-57-9]\d|6[4-9])\d\d)$(*MARK:0))/',
        '/^(?=(?:(?:[2569]\d|8)\d{3})$)(?:(?:262\d\d)$(*MARK:6)|(?=(?:2(?:[0-57-9]\d|6[4-9])\d\d)$)(?:[569]\d{4})$(*MARK:2)|(?:2(?:[0-57-9]\d|6[4-9])\d\d)$(*MARK:0)|(?:[569]\d{4})$(*MARK:1))/',
    ];

    protected ?string $internationalPrefix = '00';
    protected bool $mainCountryForCode = true;
}
