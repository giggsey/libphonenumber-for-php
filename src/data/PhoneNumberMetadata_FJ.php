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
class PhoneNumberMetadata_FJ extends PhoneMetadata
{
    protected const ID = 'FJ';
    protected const COUNTRY_CODE = 679;
    protected const GENERAL_DESC = ['45\d{5}|(?:0800\d|[235-9])\d{6}', null, [7, 11], []];
    protected const MOBILE = ['(?:[279]\d|45|5[01568]|8[034679])\d{5}', '7012345', [7], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['603\d{4}|(?:3[0-6]|6[25-7]|8[58])\d{5}', '3212345', [7], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[235-9]|45'], null, null, false],
        ['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['0'], null, null, false],
    ];

    protected const TOLL_FREE = ['0800\d{7}', '08001234567', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:45\d{5}|(?:0800\d|[235-9])\d{6})$)(?:(?=(?:603\d{4}|(?:3[0-6]|6[25-7]|8[58])\d{5})$)(?:(?:[279]\d|45|5[01568]|8[034679])\d{5})$(*MARK:2)|(?:603\d{4}|(?:3[0-6]|6[25-7]|8[58])\d{5})$(*MARK:0)|(?:(?:[279]\d|45|5[01568]|8[034679])\d{5})$(*MARK:1))/',
        11 => '/^(?=(?:45\d{5}|(?:0800\d|[235-9])\d{6})$)(?:(?:0800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[235-9]|45))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:0))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '0(?:0|52)';
    protected ?string $preferredInternationalPrefix = '00';
}
