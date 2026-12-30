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
class PhoneNumberMetadata_BQ extends PhoneMetadata
{
    protected const ID = 'BQ';
    protected const COUNTRY_CODE = 599;
    protected const LEADING_DIGITS = '[347]';
    protected const GENERAL_DESC = ['(?:[34]1|7\d)\d{5}', null, [7], []];
    protected const MOBILE = ['(?:31(?:8[14-8]|9[14578])|416[14-9]|7(?:0[01]|7[07]|8\d|9[056])\d)\d{3}', '3181234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:318[023]|41(?:6[023]|70)|7(?:1[578]|2[05]|50)\d)\d{3}', '7151234', [], []];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[34]1|7\d)\d{5})$)(?:(?=(?:(?:318[023]|41(?:6[023]|70)|7(?:1[578]|2[05]|50)\d)\d{3})$)(?:(?:31(?:8[14-8]|9[14578])|416[14-9]|7(?:0[01]|7[07]|8\d|9[056])\d)\d{3})$(*MARK:2)|(?:(?:318[023]|41(?:6[023]|70)|7(?:1[578]|2[05]|50)\d)\d{3})$(*MARK:0)|(?:(?:31(?:8[14-8]|9[14578])|416[14-9]|7(?:0[01]|7[07]|8\d|9[056])\d)\d{3})$(*MARK:1))/',
    ];

    protected ?string $internationalPrefix = '00';
}
