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
class PhoneNumberMetadata_WS extends PhoneMetadata
{
    protected const ID = 'WS';
    protected const COUNTRY_CODE = 685;
    protected const GENERAL_DESC = ['(?:[2-6]|8\d{5})\d{4}|[78]\d{6}|[68]\d{5}', null, [5, 6, 7, 10], []];
    protected const MOBILE = ['(?:7[1-35-8]|8(?:[3-7]|9\d{3}))\d{5}', '7212345', [7, 10], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['6[1-9]\d{3}|(?:[2-5]|60)\d{4}', '22123', [5, 6], []];

    protected const NUMBER_FORMAT = [
        ['(\d{5})', '$1', ['[2-5]|6[1-9]'], null, null, false],
        ['(\d{3})(\d{3,7})', '$1 $2', ['[68]'], null, null, false],
        ['(\d{2})(\d{5})', '$1 $2', ['7'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{3}', '800123', [6], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:(?:[2-6]|8\d{5})\d{4}|[78]\d{6}|[68]\d{5})$)(?:(?:6[1-9]\d{3}|(?:[2-5]|60)\d{4})$(*MARK:0))/',
        6 => '/^(?=(?:(?:[2-6]|8\d{5})\d{4}|[78]\d{6}|[68]\d{5})$)(?:(?:800\d{3})$(*MARK:3)|(?:6[1-9]\d{3}|(?:[2-5]|60)\d{4})$(*MARK:0))/',
        7 => '/^(?=(?:(?:[2-6]|8\d{5})\d{4}|[78]\d{6}|[68]\d{5})$)(?:(?:(?:7[1-35-8]|8(?:[3-7]|9\d{3}))\d{5})$(*MARK:1))/',
        10 => '/^(?=(?:(?:[2-6]|8\d{5})\d{4}|[78]\d{6}|[68]\d{5})$)(?:(?:(?:7[1-35-8]|8(?:[3-7]|9\d{3}))\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-5]|6[1-9]))(?:(\d{5}))$(*MARK:0)|(?=(?:[68]))(?:(\d{3})(\d{3,7}))$(*MARK:1)|(?=(?:7))(?:(\d{2})(\d{5}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '0';
}
