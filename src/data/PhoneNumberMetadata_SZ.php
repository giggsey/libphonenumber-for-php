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
class PhoneNumberMetadata_SZ extends PhoneMetadata
{
    protected const ID = 'SZ';
    protected const COUNTRY_CODE = 268;
    protected const GENERAL_DESC = ['0800\d{4}|(?:[237]\d|900)\d{6}', null, [8, 9], []];
    protected const MOBILE = ['7[5-9]\d{6}', '76123456', [8], []];
    protected const PREMIUM_RATE = ['900\d{6}', '900012345', [9], []];
    protected const FIXED_LINE = ['[23][2-5]\d{6}', '22171234', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['[0237]'], null, null, false],
        ['(\d{5})(\d{4})', '$1 $2', ['9'], null, null, false],
    ];

    protected const TOLL_FREE = ['0800\d{4}', '08001234', [8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['70\d{6}', '70012345', [8], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['0800\d{4}', null, [8], []];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:0800\d{4}|(?:[237]\d|900)\d{6})$)(?:(?:0800\d{4})$(*MARK:3)|(?:70\d{6})$(*MARK:6)|(?=(?:[23][2-5]\d{6})$)(?:7[5-9]\d{6})$(*MARK:2)|(?:[23][2-5]\d{6})$(*MARK:0)|(?:7[5-9]\d{6})$(*MARK:1))/',
        '/^(?=(?:0800\d{4}|(?:[237]\d|900)\d{6})$)(?:(?:900\d{6})$(*MARK:4))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[0237]))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:9))(?:(\d{5})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
