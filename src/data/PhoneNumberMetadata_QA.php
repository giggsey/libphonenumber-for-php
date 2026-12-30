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
class PhoneNumberMetadata_QA extends PhoneMetadata
{
    protected const ID = 'QA';
    protected const COUNTRY_CODE = 974;
    protected const GENERAL_DESC = ['800\d{4}|(?:2|800)\d{6}|(?:0080|[3-7])\d{7}', null, [7, 8, 9, 11], []];
    protected const MOBILE = ['[35-7]\d{7}', '33123456', [8], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['4(?:(?:[014]\d\d|999)\d|2022)\d{3}', '44123456', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['2[136]|8'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[3-7]'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{4}|(?:0080[01]|800)\d{6}', '8001234', [7, 9, 11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = ['2[136]\d{5}', '2123456', [7], []];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:800\d{4}|(?:2|800)\d{6}|(?:0080|[3-7])\d{7})$)(?:(?:800\d{4}|(?:0080[01]|800)\d{6})$(*MARK:3)|(?:2[136]\d{5})$(*MARK:8))/',
        8 => '/^(?=(?:800\d{4}|(?:2|800)\d{6}|(?:0080|[3-7])\d{7})$)(?:(?=(?:4(?:(?:[014]\d\d|999)\d|2022)\d{3})$)(?:[35-7]\d{7})$(*MARK:2)|(?:4(?:(?:[014]\d\d|999)\d|2022)\d{3})$(*MARK:0)|(?:[35-7]\d{7})$(*MARK:1))/',
        9 => '/^(?=(?:800\d{4}|(?:2|800)\d{6}|(?:0080|[3-7])\d{7})$)(?:(?:800\d{4}|(?:0080[01]|800)\d{6})$(*MARK:3))/',
        11 => '/^(?=(?:800\d{4}|(?:2|800)\d{6}|(?:0080|[3-7])\d{7})$)(?:(?:800\d{4}|(?:0080[01]|800)\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:2[136]|8))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[3-7]))(?:(\d{4})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
