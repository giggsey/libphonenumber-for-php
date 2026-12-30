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
class PhoneNumberMetadata_CO extends PhoneMetadata
{
    protected const ID = 'CO';
    protected const COUNTRY_CODE = 57;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:46|60\d\d)\d{6}|(?:1\d|[39])\d{9}', null, [8, 10, 11], [4, 7]];

    protected const MOBILE = [
        '333301[0-5]\d{3}|3333(?:00|2[5-9]|[3-9]\d)\d{4}|(?:3(?:24[1-9]|3(?:00|3[0-24-9]))|9408)\d{6}|3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7}',
        '3211234567',
        [10],
        [],
    ];

    protected const PREMIUM_RATE = ['(?:19(?:0[01]|4[78])|901)\d{7}', '19001234567', [10, 11], []];

    protected const FIXED_LINE = [
        '601055(?:[0-4]\d|50)\d\d|6010(?:[0-4]\d|5[0-4])\d{4}|(?:46|60(?:[18][1-9]|[24-7][2-9]))\d{6}',
        '6012345678',
        [8, 10],
        [4, 7],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['46'], null, null, false],
        ['(\d{3})(\d{7})', '$1 $2', ['6|90'], '($1)', '0$CC $1', false, '($1) $2'],
        ['(\d{3})(\d{7})', '$1 $2', ['3[0-357]|94'], null, '0$CC $1', false],
        ['(\d)(\d{3})(\d{7})', '$1-$2-$3', ['1'], '0$1', null, false, '0$1-$2-$3'],
    ];

    protected const TOLL_FREE = ['1800\d{7}', '18001234567', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['46'], null, null, false],
        ['(\d{3})(\d{7})', '$1 $2', ['6|90'], '($1)', '0$CC $1', false],
        ['(\d{3})(\d{7})', '$1 $2', ['3[0-357]|94'], null, '0$CC $1', false],
        ['(\d)(\d{3})(\d{7})', '$1 $2 $3', ['1'], null, null, null],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:46|60\d\d)\d{6}|(?:1\d|[39])\d{9})$)(?:(?:601055(?:[0-4]\d|50)\d\d|6010(?:[0-4]\d|5[0-4])\d{4}|(?:46|60(?:[18][1-9]|[24-7][2-9]))\d{6})$(*MARK:0))/',
        10 => '/^(?=(?:(?:46|60\d\d)\d{6}|(?:1\d|[39])\d{9})$)(?:(?:(?:19(?:0[01]|4[78])|901)\d{7})$(*MARK:4)|(?=(?:601055(?:[0-4]\d|50)\d\d|6010(?:[0-4]\d|5[0-4])\d{4}|(?:46|60(?:[18][1-9]|[24-7][2-9]))\d{6})$)(?:333301[0-5]\d{3}|3333(?:00|2[5-9]|[3-9]\d)\d{4}|(?:3(?:24[1-9]|3(?:00|3[0-24-9]))|9408)\d{6}|3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7})$(*MARK:2)|(?:601055(?:[0-4]\d|50)\d\d|6010(?:[0-4]\d|5[0-4])\d{4}|(?:46|60(?:[18][1-9]|[24-7][2-9]))\d{6})$(*MARK:0)|(?:333301[0-5]\d{3}|3333(?:00|2[5-9]|[3-9]\d)\d{4}|(?:3(?:24[1-9]|3(?:00|3[0-24-9]))|9408)\d{6}|3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7})$(*MARK:1))/',
        11 => '/^(?=(?:(?:46|60\d\d)\d{6}|(?:1\d|[39])\d{9})$)(?:(?:(?:19(?:0[01]|4[78])|901)\d{7})$(*MARK:4)|(?:1800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:46))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:6|90))(?:(\d{3})(\d{7}))$(*MARK:1)|(?=(?:3[0-357]|94))(?:(\d{3})(\d{7}))$(*MARK:2)|(?=(?:1))(?:(\d)(\d{3})(\d{7}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:46))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:6|90))(?:(\d{3})(\d{7}))$(*MARK:1)|(?=(?:3[0-357]|94))(?:(\d{3})(\d{7}))$(*MARK:2)|(?=(?:1))(?:(\d)(\d{3})(\d{7}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0([3579]|4(?:[14]4|56))?';
    protected ?string $internationalPrefix = '00(?:4(?:[14]4|56)|[579])';
    protected bool $mobileNumberPortableRegion = true;
}
