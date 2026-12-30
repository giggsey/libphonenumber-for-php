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
class PhoneNumberMetadata_SB extends PhoneMetadata
{
    protected const ID = 'SB';
    protected const COUNTRY_CODE = 677;
    protected const GENERAL_DESC = ['[6-9]\d{6}|[1-6]\d{4}', null, [5, 7], []];
    protected const MOBILE = ['(?:48|99[0-8]\d)\d{3}|(?:6[89]|7[1-9]|8[4-9]|9[0-8])\d{5}', '7421234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:1[4-79]|[23]\d|4[0-2]|5[03]|6[0-37])\d{3}', '40123', [5], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{5})', '$1 $2', ['6[89]|7|8[4-9]|9(?:[0-8]|9[0-8])'], null, null, false]];
    protected const TOLL_FREE = ['1[38]\d{3}', '18123', [5], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['5[12]\d{3}', '51123', [5], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:[6-9]\d{6}|[1-6]\d{4})$)(?:(?:1[38]\d{3})$(*MARK:3)|(?:5[12]\d{3})$(*MARK:6)|(?=(?:(?:1[4-79]|[23]\d|4[0-2]|5[03]|6[0-37])\d{3})$)(?:(?:48|99[0-8]\d)\d{3}|(?:6[89]|7[1-9]|8[4-9]|9[0-8])\d{5})$(*MARK:2)|(?:(?:1[4-79]|[23]\d|4[0-2]|5[03]|6[0-37])\d{3})$(*MARK:0)|(?:(?:48|99[0-8]\d)\d{3}|(?:6[89]|7[1-9]|8[4-9]|9[0-8])\d{5})$(*MARK:1))/',
        7 => '/^(?=(?:[6-9]\d{6}|[1-6]\d{4})$)(?:(?:(?:48|99[0-8]\d)\d{3}|(?:6[89]|7[1-9]|8[4-9]|9[0-8])\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:6[89]|7|8[4-9]|9(?:[0-8]|9[0-8])))(?:(\d{2})(\d{5}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '0[01]';
}
