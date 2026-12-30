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
class PhoneNumberMetadata_SV extends PhoneMetadata
{
    protected const ID = 'SV';
    protected const COUNTRY_CODE = 503;
    protected const GENERAL_DESC = ['[25-7]\d{7}|(?:80\d|900)\d{4}(?:\d{4})?', null, [7, 8, 11], []];
    protected const MOBILE = ['[5-7]\d{7}', '70123456', [8], []];
    protected const PREMIUM_RATE = ['900\d{4}(?:\d{4})?', '9001234', [7, 11], []];

    protected const FIXED_LINE = [
        '2(?:79(?:0[0347-9]|[1-9]\d)|89(?:0[024589]|[1-9]\d))\d{3}|2(?:[1-69]\d|[78][0-8])\d{5}',
        '21234567',
        [8],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[89]'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[25-7]'], null, null, false],
        ['(\d{3})(\d{4})(\d{4})', '$1 $2 $3', ['[89]'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{8}|80[01]\d{4}', '8001234', [7, 11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[25-7]\d{7}|(?:80\d|900)\d{4}(?:\d{4})?)$)(?:(?:900\d{4}(?:\d{4})?)$(*MARK:4)|(?:800\d{8}|80[01]\d{4})$(*MARK:3))/',
        8 => '/^(?=(?:[25-7]\d{7}|(?:80\d|900)\d{4}(?:\d{4})?)$)(?:(?=(?:2(?:79(?:0[0347-9]|[1-9]\d)|89(?:0[024589]|[1-9]\d))\d{3}|2(?:[1-69]\d|[78][0-8])\d{5})$)(?:[5-7]\d{7})$(*MARK:2)|(?:2(?:79(?:0[0347-9]|[1-9]\d)|89(?:0[024589]|[1-9]\d))\d{3}|2(?:[1-69]\d|[78][0-8])\d{5})$(*MARK:0)|(?:[5-7]\d{7})$(*MARK:1))/',
        11 => '/^(?=(?:[25-7]\d{7}|(?:80\d|900)\d{4}(?:\d{4})?)$)(?:(?:900\d{4}(?:\d{4})?)$(*MARK:4)|(?:800\d{8}|80[01]\d{4})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[25-7]))(?:(\d{4})(\d{4}))$(*MARK:1)|(?=(?:[89]))(?:(\d{3})(\d{4})(\d{4}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}
