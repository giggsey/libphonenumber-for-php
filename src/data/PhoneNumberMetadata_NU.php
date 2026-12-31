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
class PhoneNumberMetadata_NU extends PhoneMetadata
{
    protected const ID = 'NU';
    protected const COUNTRY_CODE = 683;
    protected const GENERAL_DESC = ['(?:[4-7]|888\d)\d{3}', null, [4, 7], []];
    protected const MOBILE = ['(?:[56]|888[1-9])\d{3}', '8884012', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[47]\d{3}', '7012', [4], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['8'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:(?:[4-7]|888\d)\d{3})$)(?:(?=(?:[47]\d{3})$)(?:(?:[56]|888[1-9])\d{3})$(*MARK:2)|(?:[47]\d{3})$(*MARK:0)|(?:(?:[56]|888[1-9])\d{3})$(*MARK:1))/',
        7 => '/^(?=(?:(?:[4-7]|888\d)\d{3})$)(?:(?:(?:[56]|888[1-9])\d{3})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:8))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
