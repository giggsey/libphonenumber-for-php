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
class PhoneNumberMetadata_KM extends PhoneMetadata
{
    protected const ID = 'KM';
    protected const COUNTRY_CODE = 269;
    protected const GENERAL_DESC = ['[3478]\d{6}', null, [7], [4]];
    protected const MOBILE = ['[34]\d{6}', '3212345', [], []];
    protected const PREMIUM_RATE = ['8\d{6}', '8001234', [], []];
    protected const FIXED_LINE = ['7[4-7]\d{5}', '7712345', [], [4]];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{2})(\d{2})', '$1 $2 $3', ['[3478]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[3478]\d{6})$)(?:(?:8\d{6})$(*MARK:4)|(?=(?:7[4-7]\d{5})$)(?:[34]\d{6})$(*MARK:2)|(?:7[4-7]\d{5})$(*MARK:0)|(?:[34]\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[3478]))(?:(\d{3})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
