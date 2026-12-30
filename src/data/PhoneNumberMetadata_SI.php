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
class PhoneNumberMetadata_SI extends PhoneMetadata
{
    protected const ID = 'SI';
    protected const COUNTRY_CODE = 386;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-7]\d{7}|8\d{4,7}|90\d{4,6}', null, [5, 6, 7, 8], []];
    protected const MOBILE = ['65(?:[178]\d|5[56]|6[01])\d{4}|(?:[37][01]|4[013]|51|6[489])\d{6}', '31234567', [8], []];
    protected const PREMIUM_RATE = ['89[1-3]\d{2,5}|90\d{4,6}', '90123456', [], []];
    protected const FIXED_LINE = ['(?:[1-357][2-8]|4[24-8])\d{6}', '12345678', [8], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3,6})', '$1 $2', ['8[09]|9'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{5})', '$1 $2', ['59|8'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[37][01]|4[013]|51|6'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d)(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[1-57]'], '(0$1)', null, false, '(0$1) $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80\d{4,6}', '80123456', [6, 7, 8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];

    protected const VOIP = [
        '(?:59\d\d|8(?:1(?:[67]\d|8[0-589])|2(?:0\d|2[0-37-9]|8[0-2489])|3[389]\d))\d{4}',
        '59012345',
        [8],
        [],
    ];

    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:[1-7]\d{7}|8\d{4,7}|90\d{4,6})$)(?:(?:89[1-3]\d{2,5}|90\d{4,6})$(*MARK:4))/',
        '/^(?=(?:[1-7]\d{7}|8\d{4,7}|90\d{4,6})$)(?:(?:89[1-3]\d{2,5}|90\d{4,6})$(*MARK:4)|(?:80\d{4,6})$(*MARK:3))/',
        '/^(?=(?:[1-7]\d{7}|8\d{4,7}|90\d{4,6})$)(?:(?:89[1-3]\d{2,5}|90\d{4,6})$(*MARK:4)|(?:80\d{4,6})$(*MARK:3))/',
        '/^(?=(?:[1-7]\d{7}|8\d{4,7}|90\d{4,6})$)(?:(?:89[1-3]\d{2,5}|90\d{4,6})$(*MARK:4)|(?:80\d{4,6})$(*MARK:3)|(?:(?:59\d\d|8(?:1(?:[67]\d|8[0-589])|2(?:0\d|2[0-37-9]|8[0-2489])|3[389]\d))\d{4})$(*MARK:6)|(?=(?:(?:[1-357][2-8]|4[24-8])\d{6})$)(?:65(?:[178]\d|5[56]|6[01])\d{4}|(?:[37][01]|4[013]|51|6[489])\d{6})$(*MARK:2)|(?:(?:[1-357][2-8]|4[24-8])\d{6})$(*MARK:0)|(?:65(?:[178]\d|5[56]|6[01])\d{4}|(?:[37][01]|4[013]|51|6[489])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:8[09]|9))(?:(\d{2})(\d{3,6}))$(*MARK:0)|(?=(?:59|8))(?:(\d{3})(\d{5}))$(*MARK:1)|(?=(?:[37][01]|4[013]|51|6))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:[1-57]))(?:(\d)(\d{3})(\d{2})(\d{2}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00|10(?:22|66|88|99)';
    protected ?string $preferredInternationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
