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
class PhoneNumberMetadata_CK extends PhoneMetadata
{
    protected const ID = 'CK';
    protected const COUNTRY_CODE = 682;
    protected const GENERAL_DESC = ['[2-578]\d{4}', null, [5], []];
    protected const MOBILE = ['[578]\d{4}', '71234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:2\d|3[13-7]|4[1-5])\d{3}', '21234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{3})', '$1 $2', ['[2-578]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:[2-578]\d{4})$)(?:(?=(?:(?:2\d|3[13-7]|4[1-5])\d{3})$)(?:[578]\d{4})$(*MARK:2)|(?:(?:2\d|3[13-7]|4[1-5])\d{3})$(*MARK:0)|(?:[578]\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-578]))(?:(\d{2})(\d{3}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
