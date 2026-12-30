<?php

/**
 * libphonenumber-for-php data file
 * This file has been @generated from libphonenumber data
 * Do not modify!
 * @internal
 */

declare(strict_types=1);

namespace libphonenumber\Tests\core\data;

use libphonenumber\PhoneMetadata;

/**
 * @internal
 */
class PhoneNumberMetadataForTesting_AR extends PhoneMetadata
{
    protected const ID = 'AR';
    protected const COUNTRY_CODE = 54;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-3689]\d{9,10}', null, [6, 7, 8, 9, 10, 11], []];
    protected const MOBILE = ['9\d{10}|[1-3]\d{9}', '9234567890', [10, 11], []];
    protected const PREMIUM_RATE = ['6(0\d|10)\d{7}', '6234567890', [10], []];
    protected const FIXED_LINE = ['[1-3]\d{5,9}', '1234567890', [6, 7, 8, 9, 10], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{4})', '$1 $2-$3', ['11'], '0$1', null, false, '0$1 $2-$3'],
        ['(\d{4})(\d{2})(\d{4})', '$1 $2-$3', ['1[02-9]|[23]'], '0$1', null, false, '0$1 $2-$3'],
        ['(\d)(\d{2})(\d{4})(\d{4})', '$2 15 $3-$4', ['911'], '0$1', null, false, '0$2 15 $3-$4'],
        ['(\d)(\d{4})(\d{2})(\d{4})', '$2 $3-$4', ['9(?:1[02-9]|[23])'], '0$1', '0$1 $CC', false, '0$2 $3-$4'],
        ['(\d{3})(\d{3})(\d{4})', '$1-$2-$3', ['[68]'], '0$1', null, false, '0$1-$2-$3'],
    ];

    protected const TOLL_FREE = ['80\d{8}', '8034567890', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{4})', '$1 $2-$3', ['11'], '0$1', null, false],
        ['(\d{4})(\d{2})(\d{4})', '$1 $2-$3', ['1[02-9]|[23]'], '0$1', null, false],
        ['(\d)(\d{2})(\d{4})(\d{4})', '$1 $2 $3 $4', ['911'], null, null, null],
        ['(\d)(\d{4})(\d{2})(\d{4})', '$1 $2 $3 $4', ['9(?:1[02-9]|[23])'], null, null, null],
        ['(\d{3})(\d{3})(\d{4})', '$1-$2-$3', ['[68]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:[1-3]\d{5,9})$(*MARK:0))/',
        '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:[1-3]\d{5,9})$(*MARK:0))/',
        '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:[1-3]\d{5,9})$(*MARK:0))/',
        '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:[1-3]\d{5,9})$(*MARK:0))/',
        '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:6(0\d|10)\d{7})$(*MARK:4)|(?:80\d{8})$(*MARK:3)|(?=(?:[1-3]\d{5,9})$)(?:9\d{10}|[1-3]\d{9})$(*MARK:2)|(?:[1-3]\d{5,9})$(*MARK:0)|(?:9\d{10}|[1-3]\d{9})$(*MARK:1))/',
        '/^(?=(?:[1-3689]\d{9,10})$)(?:(?:9\d{10}|[1-3]\d{9})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:11))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:0)|(?=(?:1[02-9]|[23]))(?:(\d{4})(\d{2})(\d{4}))$(*MARK:1)|(?=(?:911))(?:(\d)(\d{2})(\d{4})(\d{4}))$(*MARK:2)|(?=(?:9(?:1[02-9]|[23])))(?:(\d)(\d{4})(\d{2})(\d{4}))$(*MARK:3)|(?=(?:[68]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:4))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:11))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:0)|(?=(?:1[02-9]|[23]))(?:(\d{4})(\d{2})(\d{4}))$(*MARK:1)|(?=(?:911))(?:(\d)(\d{2})(\d{4})(\d{4}))$(*MARK:2)|(?=(?:9(?:1[02-9]|[23])))(?:(\d)(\d{4})(\d{2})(\d{4}))$(*MARK:3)|(?=(?:[68]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:4))/';

    protected ?string $nationalPrefixForParsing = '0(?:(11|343|3715)15)?';
    protected ?string $internationalPrefix = '00';
    protected ?string $nationalPrefixTransformRule = '9$1';
}
