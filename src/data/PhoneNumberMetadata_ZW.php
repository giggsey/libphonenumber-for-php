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
class PhoneNumberMetadata_ZW extends PhoneMetadata
{
    protected const ID = 'ZW';
    protected const COUNTRY_CODE = 263;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['8\d{6}(?:\d{3})?|[235-8]\d{8}', null, [7, 9, 10], [6]];
    protected const MOBILE = ['7(?:[1278]\d|3[1-9]|51|9[01])\d{6}', '712345678', [9], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:2(?:02[014]|(?:42|9\d)\d|[56]20|72[03])|3(?:123|92\d)|5(?:42\d|525)|6(?:[16-8]21|52[013])|8(?:[1349]28|523))\d{5}',
        '202012345',
        [9],
        [6, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['80'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['29[013-9]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{7})', '$1 $2', ['[256]|39|8[13-59]'], '(0$1)', null, false, '(0$1) $2'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['7'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['3'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{6})', '$1 $2', ['8'], '0$1', null, false, '0$1 $2'],
    ];

    protected const TOLL_FREE = ['80(?:[01]\d|20|8[0-8])\d{3}', '8001234', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['86(?:1[12]|22|30|44|55|77|8[368])\d{6}', '8686123456', [10], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:8\d{6}(?:\d{3})?|[235-8]\d{8})$)(?:(?:80(?:[01]\d|20|8[0-8])\d{3})$(*MARK:3))/',
        9 => '/^(?=(?:8\d{6}(?:\d{3})?|[235-8]\d{8})$)(?:(?=(?:(?:2(?:02[014]|(?:42|9\d)\d|[56]20|72[03])|3(?:123|92\d)|5(?:42\d|525)|6(?:[16-8]21|52[013])|8(?:[1349]28|523))\d{5})$)(?:7(?:[1278]\d|3[1-9]|51|9[01])\d{6})$(*MARK:2)|(?:(?:2(?:02[014]|(?:42|9\d)\d|[56]20|72[03])|3(?:123|92\d)|5(?:42\d|525)|6(?:[16-8]21|52[013])|8(?:[1349]28|523))\d{5})$(*MARK:0)|(?:7(?:[1278]\d|3[1-9]|51|9[01])\d{6})$(*MARK:1))/',
        10 => '/^(?=(?:8\d{6}(?:\d{3})?|[235-8]\d{8})$)(?:(?:86(?:1[12]|22|30|44|55|77|8[368])\d{6})$(*MARK:6))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:80))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:29[013-9]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:1)|(?=(?:[256]|39|8[13-59]))(?:(\d{2})(\d{7}))$(*MARK:2)|(?=(?:7))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:3)|(?=(?:3))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:4)|(?=(?:8))(?:(\d{4})(\d{6}))$(*MARK:5))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
