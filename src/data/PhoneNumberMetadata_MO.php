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
class PhoneNumberMetadata_MO extends PhoneMetadata
{
    protected const ID = 'MO';
    protected const COUNTRY_CODE = 853;
    protected const GENERAL_DESC = ['0800\d{3}|(?:28|[68]\d)\d{6}', null, [7, 8], []];

    protected const MOBILE = [
        '6800[0-79]\d{3}|6(?:[235]\d\d|6(?:0[0-5]|[1-9]\d)|8(?:0[1-9]|[14-8]\d|2[5-9]|[39][0-4]))\d{4}',
        '66123456',
        [8],
        [],
    ];

    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:28[2-9]|8(?:11|[2-57-9]\d))\d{5}', '28212345', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{3})', '$1 $2', ['0'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[268]'], null, null, false],
    ];

    protected const TOLL_FREE = ['0800\d{3}', '0800501', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:0800\d{3}|(?:28|[68]\d)\d{6})$)(?:(?:0800\d{3})$(*MARK:3))/',
        '/^(?=(?:0800\d{3}|(?:28|[68]\d)\d{6})$)(?:(?=(?:(?:28[2-9]|8(?:11|[2-57-9]\d))\d{5})$)(?:6800[0-79]\d{3}|6(?:[235]\d\d|6(?:0[0-5]|[1-9]\d)|8(?:0[1-9]|[14-8]\d|2[5-9]|[39][0-4]))\d{4})$(*MARK:2)|(?:(?:28[2-9]|8(?:11|[2-57-9]\d))\d{5})$(*MARK:0)|(?:6800[0-79]\d{3}|6(?:[235]\d\d|6(?:0[0-5]|[1-9]\d)|8(?:0[1-9]|[14-8]\d|2[5-9]|[39][0-4]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:0))(?:(\d{4})(\d{3}))$(*MARK:0)|(?=(?:[268]))(?:(\d{4})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
