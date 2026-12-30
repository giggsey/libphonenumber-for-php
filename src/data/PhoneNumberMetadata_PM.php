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
class PhoneNumberMetadata_PM extends PhoneMetadata
{
    protected const ID = 'PM';
    protected const COUNTRY_CODE = 508;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[78]\d{8}|[2-9]\d{5}', null, [6, 9], []];
    protected const MOBILE = ['708(?:4[0-5]|5[0-6])\d{4}|(?:[236-9]\d|4[02-489]|5[02-9])\d{4}', '551234', [], []];
    protected const PREMIUM_RATE = ['8[129]\d{7}', '810123456', [9], []];
    protected const FIXED_LINE = ['80[6-9]\d{6}|(?:[236-9]\d|4[1-35-9]|5[0-47-9])\d{4}', '430123', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})', '$1 $2 $3', ['[2-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['7'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['8'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '800012345', [9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[78]\d{8}|[2-9]\d{5})$)(?:(?=(?:80[6-9]\d{6}|(?:[236-9]\d|4[1-35-9]|5[0-47-9])\d{4})$)(?:708(?:4[0-5]|5[0-6])\d{4}|(?:[236-9]\d|4[02-489]|5[02-9])\d{4})$(*MARK:2)|(?:80[6-9]\d{6}|(?:[236-9]\d|4[1-35-9]|5[0-47-9])\d{4})$(*MARK:0)|(?:708(?:4[0-5]|5[0-6])\d{4}|(?:[236-9]\d|4[02-489]|5[02-9])\d{4})$(*MARK:1))/',
        9 => '/^(?=(?:[78]\d{8}|[2-9]\d{5})$)(?:(?:8[129]\d{7})$(*MARK:4)|(?:80[0-5]\d{6})$(*MARK:3)|(?=(?:80[6-9]\d{6}|(?:[236-9]\d|4[1-35-9]|5[0-47-9])\d{4})$)(?:708(?:4[0-5]|5[0-6])\d{4}|(?:[236-9]\d|4[02-489]|5[02-9])\d{4})$(*MARK:2)|(?:80[6-9]\d{6}|(?:[236-9]\d|4[1-35-9]|5[0-47-9])\d{4})$(*MARK:0)|(?:708(?:4[0-5]|5[0-6])\d{4}|(?:[236-9]\d|4[02-489]|5[02-9])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-9]))(?:(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:7))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:8))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
