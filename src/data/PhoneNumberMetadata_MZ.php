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
class PhoneNumberMetadata_MZ extends PhoneMetadata
{
    protected const ID = 'MZ';
    protected const COUNTRY_CODE = 258;
    protected const GENERAL_DESC = ['(?:2|8\d)\d{7}', null, [8, 9], []];
    protected const MOBILE = ['8[2-9]\d{7}', '821234567', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:[1346]\d|5[0-2]|[78][12]|93)\d{5}', '21123456', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['2|8[2-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:2|8\d)\d{7})$)(?:(?:2(?:[1346]\d|5[0-2]|[78][12]|93)\d{5})$(*MARK:0))/',
        '/^(?=(?:(?:2|8\d)\d{7})$)(?:(?:800\d{6})$(*MARK:3)|(?:8[2-9]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2|8[2-9]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
