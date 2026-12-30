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
class PhoneNumberMetadata_BI extends PhoneMetadata
{
    protected const ID = 'BI';
    protected const COUNTRY_CODE = 257;
    protected const GENERAL_DESC = ['(?:[267]\d|31)\d{6}', null, [8], []];
    protected const MOBILE = ['(?:29|6[1-9]|7[125-9])\d{6}', '79561234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:22|31)\d{6}', '22201234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[2367]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[267]\d|31)\d{6})$)(?:(?=(?:(?:22|31)\d{6})$)(?:(?:29|6[1-9]|7[125-9])\d{6})$(*MARK:2)|(?:(?:22|31)\d{6})$(*MARK:0)|(?:(?:29|6[1-9]|7[125-9])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2367]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
