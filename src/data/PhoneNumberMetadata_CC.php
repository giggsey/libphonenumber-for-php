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
class PhoneNumberMetadata_CC extends PhoneMetadata
{
    protected const ID = 'CC';
    protected const COUNTRY_CODE = 61;
    protected const NATIONAL_PREFIX = '0';

    protected const GENERAL_DESC = [
        '1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7}',
        null,
        [6, 7, 8, 9, 10, 12],
        [],
    ];

    protected const MOBILE = [
        '4(?:79[01]|83[0-36-9]|9(?:5[0-3]|6[0-4]))\d{5}|4(?:[0-36]\d|4[047-9]|[58][0-24-9]|7[02-8]|9[0-47-9])\d{6}',
        '412345678',
        [9],
        [],
    ];

    protected const PREMIUM_RATE = ['190[0-26]\d{6}', '1900123456', [10], []];

    protected const FIXED_LINE = [
        '8(?:51(?:0(?:02|31|60|89)|1(?:18|76)|223)|91(?:0(?:1[0-2]|29)|1(?:[28]2|50|79)|2(?:10|64)|3(?:[06]8|22)|4[29]8|62\d|70[23]|959))\d{3}',
        '891621234',
        [9],
        [8],
    ];

    protected const TOLL_FREE = ['180(?:0\d{3}|2)\d{3}', '1800123456', [7, 10], []];
    protected const SHARED_COST = ['13(?:00\d{6}(?:\d{2})?|45[0-4]\d{3})|13\d{4}', '1300123456', [6, 8, 10, 12], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['14(?:5(?:1[0458]|[23][458])|71\d)\d{4}', '147101234', [9], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:13(?:00\d{6}(?:\d{2})?|45[0-4]\d{3})|13\d{4})$(*MARK:5))/',
        7 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:180(?:0\d{3}|2)\d{3})$(*MARK:3))/',
        8 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:13(?:00\d{6}(?:\d{2})?|45[0-4]\d{3})|13\d{4})$(*MARK:5))/',
        9 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:14(?:5(?:1[0458]|[23][458])|71\d)\d{4})$(*MARK:6)|(?=(?:8(?:51(?:0(?:02|31|60|89)|1(?:18|76)|223)|91(?:0(?:1[0-2]|29)|1(?:[28]2|50|79)|2(?:10|64)|3(?:[06]8|22)|4[29]8|62\d|70[23]|959))\d{3})$)(?:4(?:79[01]|83[0-36-9]|9(?:5[0-3]|6[0-4]))\d{5}|4(?:[0-36]\d|4[047-9]|[58][0-24-9]|7[02-8]|9[0-47-9])\d{6})$(*MARK:2)|(?:8(?:51(?:0(?:02|31|60|89)|1(?:18|76)|223)|91(?:0(?:1[0-2]|29)|1(?:[28]2|50|79)|2(?:10|64)|3(?:[06]8|22)|4[29]8|62\d|70[23]|959))\d{3})$(*MARK:0)|(?:4(?:79[01]|83[0-36-9]|9(?:5[0-3]|6[0-4]))\d{5}|4(?:[0-36]\d|4[047-9]|[58][0-24-9]|7[02-8]|9[0-47-9])\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:190[0-26]\d{6})$(*MARK:4)|(?:180(?:0\d{3}|2)\d{3})$(*MARK:3)|(?:13(?:00\d{6}(?:\d{2})?|45[0-4]\d{3})|13\d{4})$(*MARK:5))/',
        12 => '/^(?=(?:1(?:[0-79]\d{8}(?:\d{2})?|8[0-24-9]\d{7})|[148]\d{8}|1\d{5,7})$)(?:(?:13(?:00\d{6}(?:\d{2})?|45[0-4]\d{3})|13\d{4})$(*MARK:5))/',
    ];

    protected ?string $nationalPrefixForParsing = '([59]\d{7})$|0';
    protected ?string $internationalPrefix = '001[14-689]|14(?:1[14]|34|4[17]|[56]6|7[47]|88)0011';
    protected ?string $preferredInternationalPrefix = '0011';
    protected ?string $nationalPrefixTransformRule = '8$1';
}
