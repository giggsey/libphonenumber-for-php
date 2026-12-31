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
class PhoneNumberMetadata_UY extends PhoneMetadata
{
    protected const ID = 'UY';
    protected const COUNTRY_CODE = 598;
    protected const NATIONAL_PREFIX = '0';

    protected const GENERAL_DESC = [
        '0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5}',
        null,
        [4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
        [],
    ];

    protected const MOBILE = ['9[1-9]\d{6}', '94231234', [8], []];
    protected const PREMIUM_RATE = ['90[0-8]\d{4}', '9001234', [7], []];
    protected const FIXED_LINE = ['(?:1(?:770|9(?:20|[89]7))|(?:2\d|4[2-7])\d\d)\d{4}', '21231234', [8], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{4,5})', '$1', ['21'], null, null, false],
        ['(\d{3})(\d{3,4})', '$1 $2', ['0'], null, null, false],
        ['(\d{3})(\d{4})', '$1 $2', ['[49]0|8'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['9'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{4})(\d{4})', '$1 $2', ['[124]'], null, null, false],
        ['(\d{3})(\d{3})(\d{2,4})', '$1 $2 $3', ['0'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})(\d{2,4})', '$1 $2 $3 $4', ['0'], null, null, false],
    ];

    protected const TOLL_FREE = ['0004\d{2,9}|(?:405|80[05])\d{4}', '8001234', [6, 7, 8, 9, 10, 11, 12, 13], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['21\d{2,3}', '21123', [4, 5], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:21\d{2,3})$(*MARK:9))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:21\d{2,3})$(*MARK:9))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:90[0-8]\d{4})$(*MARK:4)|(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3)|(?=(?:(?:1(?:770|9(?:20|[89]7))|(?:2\d|4[2-7])\d\d)\d{4})$)(?:9[1-9]\d{6})$(*MARK:2)|(?:(?:1(?:770|9(?:20|[89]7))|(?:2\d|4[2-7])\d\d)\d{4})$(*MARK:0)|(?:9[1-9]\d{6})$(*MARK:1))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:0004\d{2,9}|[1249]\d{7}|2\d{3,4}|(?:[49]\d|80)\d{5})$)(?:(?:0004\d{2,9}|(?:405|80[05])\d{4})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:21))(?:(\d{4,5}))$(*MARK:0)|(?=(?:0))(?:(\d{3})(\d{3,4}))$(*MARK:1)|(?=(?:[49]0|8))(?:(\d{3})(\d{4}))$(*MARK:2)|(?=(?:9))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:3)|(?=(?:[124]))(?:(\d{4})(\d{4}))$(*MARK:4)|(?=(?:0))(?:(\d{3})(\d{3})(\d{2,4}))$(*MARK:5)|(?=(?:0))(?:(\d{3})(\d{3})(\d{3})(\d{2,4}))$(*MARK:6))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '0(?:0|1[3-9]\d)';
    protected ?string $preferredInternationalPrefix = '00';
    protected ?string $preferredExtnPrefix = ' int. ';
}
