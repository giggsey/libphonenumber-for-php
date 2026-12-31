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
class PhoneNumberMetadata_AD extends PhoneMetadata
{
    protected const ID = 'AD';
    protected const COUNTRY_CODE = 376;
    protected const GENERAL_DESC = ['(?:1|6\d)\d{7}|[135-9]\d{5}', null, [6, 8, 9], []];
    protected const MOBILE = ['690\d{6}|[356]\d{5}', '312345', [6, 9], []];
    protected const PREMIUM_RATE = ['[19]\d{5}', '912345', [6], []];
    protected const FIXED_LINE = ['[78]\d{5}', '712345', [6], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})', '$1 $2', ['[135-9]'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['1'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['6'], null, null, false],
    ];

    protected const TOLL_FREE = ['180[02]\d{4}', '18001234', [8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['1800\d{4}', null, [8], []];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:(?:1|6\d)\d{7}|[135-9]\d{5})$)(?:(?:[19]\d{5})$(*MARK:4)|(?=(?:[78]\d{5})$)(?:690\d{6}|[356]\d{5})$(*MARK:2)|(?:[78]\d{5})$(*MARK:0)|(?:690\d{6}|[356]\d{5})$(*MARK:1))/',
        8 => '/^(?=(?:(?:1|6\d)\d{7}|[135-9]\d{5})$)(?:(?:180[02]\d{4})$(*MARK:3))/',
        9 => '/^(?=(?:(?:1|6\d)\d{7}|[135-9]\d{5})$)(?:(?:690\d{6}|[356]\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[135-9]))(?:(\d{3})(\d{3}))$(*MARK:0)|(?=(?:1))(?:(\d{4})(\d{4}))$(*MARK:1)|(?=(?:6))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}
