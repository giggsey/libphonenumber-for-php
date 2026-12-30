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
class PhoneNumberMetadata_BN extends PhoneMetadata
{
    protected const ID = 'BN';
    protected const COUNTRY_CODE = 673;
    protected const GENERAL_DESC = ['[2-578]\d{6}', null, [7], []];
    protected const MOBILE = ['(?:22[89]|[78]\d\d)\d{4}', '7123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['22[0-7]\d{4}|(?:2[013-9]|[34]\d|5[0-25-9])\d{5}', '2345678', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[2-578]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['5[34]\d{5}', '5345678', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[2-578]\d{6})$)(?:(?:5[34]\d{5})$(*MARK:6)|(?=(?:22[0-7]\d{4}|(?:2[013-9]|[34]\d|5[0-25-9])\d{5})$)(?:(?:22[89]|[78]\d\d)\d{4})$(*MARK:2)|(?:22[0-7]\d{4}|(?:2[013-9]|[34]\d|5[0-25-9])\d{5})$(*MARK:0)|(?:(?:22[89]|[78]\d\d)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-578]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
