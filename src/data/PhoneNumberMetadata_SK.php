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
class PhoneNumberMetadata_SK extends PhoneMetadata
{
    protected const ID = 'SK';
    protected const COUNTRY_CODE = 421;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[2-689]\d{8}|[2-59]\d{6}|[2-5]\d{5}', null, [6, 7, 9], []];
    protected const MOBILE = ['909[1-9]\d{5}|9(?:0[1-8]|1[0-24-9]|4[03-57-9]|5\d)\d{6}', '912123456', [9], []];
    protected const PREMIUM_RATE = ['9(?:00|[78]\d)\d{6}', '900123456', [9], []];

    protected const FIXED_LINE = [
        '(?:2(?:16|[2-9]\d{3})|(?:(?:[3-5][1-8]\d|819)\d|601[1-5])\d)\d{4}|(?:2|[3-5][1-8])1[67]\d{3}|[3-5][1-8]16\d\d',
        '221234567',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d)(\d{2})(\d{3,4})', '$1 $2 $3', ['21'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{2})(\d{2,3})', '$1 $2 $3', ['[3-5][1-8]1', '[3-5][1-8]1[67]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{3})', '$1 $2', ['909', '9090'], '0$1', null, false, '0$1 $2'],
        ['(\d)(\d{3})(\d{3})(\d{2})', '$1 $2 $3 $4', ['2'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[689]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[3-5]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['800\d{6}', '800123456', [9], []];
    protected const SHARED_COST = ['8[5-9]\d{7}', '850123456', [9], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['6(?:02|5[0-4]|9[0-6])\d{6}', '690123456', [9], []];
    protected const PAGER = ['9090\d{3}', '9090123', [7], []];
    protected const UAN = ['96\d{7}', '961234567', [9], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['9090\d{3}|(?:602|8(?:00|[5-9]\d)|9(?:00|[78]\d))\d{6}', null, [7, 9], []];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d)(\d{2})(\d{3,4})', '$1 $2 $3', ['21'], '0$1', null, false],
        ['(\d{2})(\d{2})(\d{2,3})', '$1 $2 $3', ['[3-5][1-8]1', '[3-5][1-8]1[67]'], '0$1', null, false],
        ['(\d)(\d{3})(\d{3})(\d{2})', '$1 $2 $3 $4', ['2'], '0$1', null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[689]'], '0$1', null, false],
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[3-5]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[2-689]\d{8}|[2-59]\d{6}|[2-5]\d{5})$)(?:(?:(?:2(?:16|[2-9]\d{3})|(?:(?:[3-5][1-8]\d|819)\d|601[1-5])\d)\d{4}|(?:2|[3-5][1-8])1[67]\d{3}|[3-5][1-8]16\d\d)$(*MARK:0))/',
        7 => '/^(?=(?:[2-689]\d{8}|[2-59]\d{6}|[2-5]\d{5})$)(?:(?:9090\d{3})$(*MARK:8)|(?:(?:2(?:16|[2-9]\d{3})|(?:(?:[3-5][1-8]\d|819)\d|601[1-5])\d)\d{4}|(?:2|[3-5][1-8])1[67]\d{3}|[3-5][1-8]16\d\d)$(*MARK:0))/',
        9 => '/^(?=(?:[2-689]\d{8}|[2-59]\d{6}|[2-5]\d{5})$)(?:(?:9(?:00|[78]\d)\d{6})$(*MARK:4)|(?:800\d{6})$(*MARK:3)|(?:8[5-9]\d{7})$(*MARK:5)|(?:6(?:02|5[0-4]|9[0-6])\d{6})$(*MARK:6)|(?:96\d{7})$(*MARK:9)|(?=(?:(?:2(?:16|[2-9]\d{3})|(?:(?:[3-5][1-8]\d|819)\d|601[1-5])\d)\d{4}|(?:2|[3-5][1-8])1[67]\d{3}|[3-5][1-8]16\d\d)$)(?:909[1-9]\d{5}|9(?:0[1-8]|1[0-24-9]|4[03-57-9]|5\d)\d{6})$(*MARK:2)|(?:(?:2(?:16|[2-9]\d{3})|(?:(?:[3-5][1-8]\d|819)\d|601[1-5])\d)\d{4}|(?:2|[3-5][1-8])1[67]\d{3}|[3-5][1-8]16\d\d)$(*MARK:0)|(?:909[1-9]\d{5}|9(?:0[1-8]|1[0-24-9]|4[03-57-9]|5\d)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:21))(?:(\d)(\d{2})(\d{3,4}))$(*MARK:0)|(?=(?:[3-5][1-8]1[67]))(?:(\d{2})(\d{2})(\d{2,3}))$(*MARK:1)|(?=(?:9090))(?:(\d{4})(\d{3}))$(*MARK:2)|(?=(?:2))(?:(\d)(\d{3})(\d{3})(\d{2}))$(*MARK:3)|(?=(?:[689]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:4)|(?=(?:[3-5]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:5))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:21))(?:(\d)(\d{2})(\d{3,4}))$(*MARK:0)|(?=(?:[3-5][1-8]1[67]))(?:(\d{2})(\d{2})(\d{2,3}))$(*MARK:1)|(?=(?:2))(?:(\d)(\d{3})(\d{3})(\d{2}))$(*MARK:2)|(?=(?:[689]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:3)|(?=(?:[3-5]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
