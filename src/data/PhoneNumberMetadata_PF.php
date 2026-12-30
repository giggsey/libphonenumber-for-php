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
class PhoneNumberMetadata_PF extends PhoneMetadata
{
    protected const ID = 'PF';
    protected const COUNTRY_CODE = 689;
    protected const GENERAL_DESC = ['4\d{5}(?:\d{2})?|8\d{7,8}', null, [6, 8, 9], []];
    protected const MOBILE = ['8[7-9]\d{6}', '87123456', [8], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['4(?:0[4-689]|9[4-68])\d{5}', '40412345', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})', '$1 $2 $3', ['44'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['4|8[7-9]'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '800012345', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['499\d{5}', '49901234', [8], []];
    protected const PAGER = [];
    protected const UAN = ['44\d{4}', '440123', [6], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['44\d{4}', null, [6], []];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:4\d{5}(?:\d{2})?|8\d{7,8})$)(?:(?:44\d{4})$(*MARK:9))/',
        8 => '/^(?=(?:4\d{5}(?:\d{2})?|8\d{7,8})$)(?:(?:499\d{5})$(*MARK:6)|(?=(?:4(?:0[4-689]|9[4-68])\d{5})$)(?:8[7-9]\d{6})$(*MARK:2)|(?:4(?:0[4-689]|9[4-68])\d{5})$(*MARK:0)|(?:8[7-9]\d{6})$(*MARK:1))/',
        9 => '/^(?=(?:4\d{5}(?:\d{2})?|8\d{7,8})$)(?:(?:80[0-5]\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:44))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:4|8[7-9]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}
