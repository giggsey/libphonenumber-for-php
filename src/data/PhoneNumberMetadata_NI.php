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
class PhoneNumberMetadata_NI extends PhoneMetadata
{
    protected const ID = 'NI';
    protected const COUNTRY_CODE = 505;
    protected const GENERAL_DESC = ['(?:1800|[25-8]\d{3})\d{4}', null, [8], []];

    protected const MOBILE = [
        '(?:5(?:5[0-7]|[78]\d)|6(?:20|3[035]|4[045]|5[05]|77|8[1-9]|9[059])|(?:7[5-8]|8\d)\d)\d{5}',
        '81234567',
        [],
        [],
    ];

    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2\d{7}', '21234567', [], []];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1 $2', ['[125-8]'], null, null, false]];
    protected const TOLL_FREE = ['1800\d{4}', '18001234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:1800|[25-8]\d{3})\d{4})$)(?:(?:1800\d{4})$(*MARK:3)|(?=(?:2\d{7})$)(?:(?:5(?:5[0-7]|[78]\d)|6(?:20|3[035]|4[045]|5[05]|77|8[1-9]|9[059])|(?:7[5-8]|8\d)\d)\d{5})$(*MARK:2)|(?:2\d{7})$(*MARK:0)|(?:(?:5(?:5[0-7]|[78]\d)|6(?:20|3[035]|4[045]|5[05]|77|8[1-9]|9[059])|(?:7[5-8]|8\d)\d)\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[125-8]))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
