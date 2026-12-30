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
class PhoneNumberMetadata_TH extends PhoneMetadata
{
    protected const ID = 'TH';
    protected const COUNTRY_CODE = 66;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:001800|[2-57]|[689]\d)\d{7}|1\d{7,9}', null, [8, 9, 10, 13], []];
    protected const MOBILE = ['(?:(?:14|[89]\d)\d\d|6(?:[1-6]\d\d|7(?:1[0-8]|2[4-7]|3[1-6])))\d{5}', '812345678', [9], []];
    protected const PREMIUM_RATE = ['1900\d{6}', '1900123456', [10], []];
    protected const FIXED_LINE = ['(?:1[0689]|2\d|3[2-9]|4[2-5]|5[2-6]|7[3-7])\d{6}', '21234567', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['2'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[13-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['(?:001800\d|1800)\d{6}', '1800123456', [10, 13], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['6[08]\d{7}', '601234567', [9], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:001800|[2-57]|[689]\d)\d{7}|1\d{7,9})$)(?:(?:(?:1[0689]|2\d|3[2-9]|4[2-5]|5[2-6]|7[3-7])\d{6})$(*MARK:0))/',
        9 => '/^(?=(?:(?:001800|[2-57]|[689]\d)\d{7}|1\d{7,9})$)(?:(?:6[08]\d{7})$(*MARK:6)|(?:(?:(?:14|[89]\d)\d\d|6(?:[1-6]\d\d|7(?:1[0-8]|2[4-7]|3[1-6])))\d{5})$(*MARK:1))/',
        10 => '/^(?=(?:(?:001800|[2-57]|[689]\d)\d{7}|1\d{7,9})$)(?:(?:1900\d{6})$(*MARK:4)|(?:(?:001800\d|1800)\d{6})$(*MARK:3))/',
        13 => '/^(?=(?:(?:001800|[2-57]|[689]\d)\d{7}|1\d{7,9})$)(?:(?:(?:001800\d|1800)\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:2))(?:(\d)(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[13-9]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:1)|(?=(?:1))(?:(\d{4})(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00[1-9]';
    protected bool $mobileNumberPortableRegion = true;
}
