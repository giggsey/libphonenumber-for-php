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
class PhoneNumberMetadata_BF extends PhoneMetadata
{
    protected const ID = 'BF';
    protected const COUNTRY_CODE = 226;
    protected const GENERAL_DESC = ['[024-7]\d{7}', null, [8], []];
    protected const MOBILE = ['(?:0[1-7]|4[4-6]|5[0-8]|[67]\d)\d{6}', '70123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2[045]\d{6}', '20491234', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[024-7]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[024-7]\d{7})$)(?:(?=(?:2[045]\d{6})$)(?:(?:0[1-7]|4[4-6]|5[0-8]|[67]\d)\d{6})$(*MARK:2)|(?:2[045]\d{6})$(*MARK:0)|(?:(?:0[1-7]|4[4-6]|5[0-8]|[67]\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[024-7]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
