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
class PhoneNumberMetadata_CR extends PhoneMetadata
{
    protected const ID = 'CR';
    protected const COUNTRY_CODE = 506;
    protected const GENERAL_DESC = ['(?:8\d|90)\d{8}|(?:[24-8]\d{3}|3005)\d{4}', null, [8, 10], []];
    protected const MOBILE = ['(?:3005\d|6500[01])\d{3}|(?:5[07]|6[0-4]|7[0-3]|8[3-9])\d{6}', '83123456', [8], []];
    protected const PREMIUM_RATE = ['90[059]\d{7}', '9001234567', [10], []];
    protected const FIXED_LINE = ['2(?:010|1(?:0[7-9]|[1-9]\d)|[24-7]\d\d)\d{4}', '22123456', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['[2-7]|8[3-9]'], null, '$CC $1', false],
        ['(\d{3})(\d{3})(\d{4})', '$1-$2-$3', ['[89]'], null, '$CC $1', false],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:2(?:00[0-3]|10[0-6])|4\d{3}|5100)\d{4}', '40001234', [8], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:8\d|90)\d{8}|(?:[24-8]\d{3}|3005)\d{4})$)(?:(?:(?:2(?:00[0-3]|10[0-6])|4\d{3}|5100)\d{4})$(*MARK:6)|(?=(?:2(?:010|1(?:0[7-9]|[1-9]\d)|[24-7]\d\d)\d{4})$)(?:(?:3005\d|6500[01])\d{3}|(?:5[07]|6[0-4]|7[0-3]|8[3-9])\d{6})$(*MARK:2)|(?:2(?:010|1(?:0[7-9]|[1-9]\d)|[24-7]\d\d)\d{4})$(*MARK:0)|(?:(?:3005\d|6500[01])\d{3}|(?:5[07]|6[0-4]|7[0-3]|8[3-9])\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:(?:8\d|90)\d{8}|(?:[24-8]\d{3}|3005)\d{4})$)(?:(?:90[059]\d{7})$(*MARK:4)|(?:800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-7]|8[3-9]))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:[89]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '(19(?:0[01589]|1[129]|20|5[45]|6[56]|75|88|99))';
    protected ?string $internationalPrefix = '00';
}
