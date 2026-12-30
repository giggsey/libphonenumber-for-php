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
class PhoneNumberMetadata_KZ extends PhoneMetadata
{
    protected const ID = 'KZ';
    protected const COUNTRY_CODE = 7;
    protected const LEADING_DIGITS = '7';
    protected const NATIONAL_PREFIX = '8';
    protected const GENERAL_DESC = ['8\d{13}|[78]\d{9}', null, [10, 14], [5, 6, 7]];
    protected const MOBILE = ['7(?:0[0-25-8]|47|6[0-4]|7[15-8]|85)\d{7}', '7710009998', [10], []];
    protected const PREMIUM_RATE = ['809\d{7}', '8091234567', [10], []];

    protected const FIXED_LINE = [
        '7(?:1(?:0(?:[23]\d|4[0-3]|59|63)|1(?:[23]\d|4[0-79]|59)|2(?:[23]\d|59)|3(?:2\d|3[0-79]|4[0-35-9]|59)|4(?:[24]\d|3[013-9]|5[1-9]|97)|5(?:2\d|3[1-9]|4[0-7]|59)|6(?:[2-4]\d|5[19]|61)|72\d|8(?:[27]\d|3[1-46-9]|4[0-5]|59))|2(?:1(?:[23]\d|4[46-9]|5[3469])|2(?:2\d|3[0679]|46|5[12679])|3(?:[2-4]\d|5[139])|4(?:2\d|3[1-35-9]|59)|5(?:[23]\d|4[0-8]|59|61)|6(?:2\d|3[1-9]|4[0-4]|59)|7(?:[2379]\d|40|5[279])|8(?:[23]\d|4[0-3]|59)|9(?:2\d|3[124578]|59)))\d{5}',
        '7123456789',
        [10],
        [5, 6, 7],
    ];

    protected const TOLL_FREE = ['8(?:00|108\d{3})\d{7}', '8001234567', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['808\d{7}', '8081234567', [10], []];
    protected const VOIP = ['751\d{7}', '7511234567', [10], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['751\d{7}', null, [10], []];

    protected const NUMBER_TYPE_PATTERNS = [
        10 => '/^(?=(?:8\d{13}|[78]\d{9})$)(?:(?:809\d{7})$(*MARK:4)|(?:8(?:00|108\d{3})\d{7})$(*MARK:3)|(?:751\d{7})$(*MARK:6)|(?:808\d{7})$(*MARK:7)|(?=(?:7(?:1(?:0(?:[23]\d|4[0-3]|59|63)|1(?:[23]\d|4[0-79]|59)|2(?:[23]\d|59)|3(?:2\d|3[0-79]|4[0-35-9]|59)|4(?:[24]\d|3[013-9]|5[1-9]|97)|5(?:2\d|3[1-9]|4[0-7]|59)|6(?:[2-4]\d|5[19]|61)|72\d|8(?:[27]\d|3[1-46-9]|4[0-5]|59))|2(?:1(?:[23]\d|4[46-9]|5[3469])|2(?:2\d|3[0679]|46|5[12679])|3(?:[2-4]\d|5[139])|4(?:2\d|3[1-35-9]|59)|5(?:[23]\d|4[0-8]|59|61)|6(?:2\d|3[1-9]|4[0-4]|59)|7(?:[2379]\d|40|5[279])|8(?:[23]\d|4[0-3]|59)|9(?:2\d|3[124578]|59)))\d{5})$)(?:7(?:0[0-25-8]|47|6[0-4]|7[15-8]|85)\d{7})$(*MARK:2)|(?:7(?:1(?:0(?:[23]\d|4[0-3]|59|63)|1(?:[23]\d|4[0-79]|59)|2(?:[23]\d|59)|3(?:2\d|3[0-79]|4[0-35-9]|59)|4(?:[24]\d|3[013-9]|5[1-9]|97)|5(?:2\d|3[1-9]|4[0-7]|59)|6(?:[2-4]\d|5[19]|61)|72\d|8(?:[27]\d|3[1-46-9]|4[0-5]|59))|2(?:1(?:[23]\d|4[46-9]|5[3469])|2(?:2\d|3[0679]|46|5[12679])|3(?:[2-4]\d|5[139])|4(?:2\d|3[1-35-9]|59)|5(?:[23]\d|4[0-8]|59|61)|6(?:2\d|3[1-9]|4[0-4]|59)|7(?:[2379]\d|40|5[279])|8(?:[23]\d|4[0-3]|59)|9(?:2\d|3[124578]|59)))\d{5})$(*MARK:0)|(?:7(?:0[0-25-8]|47|6[0-4]|7[15-8]|85)\d{7})$(*MARK:1))/',
        14 => '/^(?=(?:8\d{13}|[78]\d{9})$)(?:(?:8(?:00|108\d{3})\d{7})$(*MARK:3))/',
    ];

    protected ?string $nationalPrefixForParsing = '8';
    protected ?string $internationalPrefix = '810';
    protected ?string $preferredInternationalPrefix = '8~10';
    protected bool $mobileNumberPortableRegion = true;
}
