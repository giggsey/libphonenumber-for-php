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
class PhoneNumberMetadataForTesting_DE extends PhoneMetadata
{
    protected const ID = 'DE';
    protected const COUNTRY_CODE = 49;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['\d{4,14}', null, [4, 5, 6, 7, 8, 9, 10, 11], [2, 3]];
    protected const MOBILE = ['1(5\d{9}|7\d{8}|6[02]\d{8}|63\d{7})', '15123456789', [10, 11], []];
    protected const PREMIUM_RATE = ['900([135]\d{6}|9\d{7})', '9001234567', [10, 11], []];
    protected const FIXED_LINE = ['(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8}', '30123456', [], [2, 3]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3,8})', '$1 $2', ['2|3[3-9]|906|[4-9][1-9]1'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{4,11})', '$1/$2', ['[34]0|[68]9'], '0$1', null, false, '0$1/$2'],
        ['(\d{2})(\d{2})', '$1 $2', ['[4-9]', '[4-6]|[7-9](?:\d[1-9]|[1-9]\d)'], '0$1', null, false, '0$1 $2'],
        ['(\d{4})(\d{2,7})', '$1 $2', ['[4-9]', '[4-6]|[7-9](?:\d[1-9]|[1-9]\d)'], '0$1', null, false, '0$1 $2'],
        ['(\d{3})(\d{1})(\d{6})', '$1 $2 $3', ['800'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{3,4})(\d{4})', '$1 $2 $3', ['900'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{7}', '8001234567', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        4 => '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0))/',
        '/^(?=(?:\d{4,14})$)(?:(?:900([135]\d{6}|9\d{7}))$(*MARK:4)|(?:800\d{7})$(*MARK:3)|(?=(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$)(?:1(5\d{9}|7\d{8}|6[02]\d{8}|63\d{7}))$(*MARK:2)|(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0)|(?:1(5\d{9}|7\d{8}|6[02]\d{8}|63\d{7}))$(*MARK:1))/',
        '/^(?=(?:\d{4,14})$)(?:(?:900([135]\d{6}|9\d{7}))$(*MARK:4)|(?=(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$)(?:1(5\d{9}|7\d{8}|6[02]\d{8}|63\d{7}))$(*MARK:2)|(?:(?:[24-6]\d{2}|3[03-9]\d|[789](?:0[2-9]|[1-9]\d))\d{1,8})$(*MARK:0)|(?:1(5\d{9}|7\d{8}|6[02]\d{8}|63\d{7}))$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:2|3[3-9]|906|[4-9][1-9]1))(?:(\d{3})(\d{3,8}))$(*MARK:0)|(?=(?:[34]0|[68]9))(?:(\d{2})(\d{4,11}))$(*MARK:1)|(?=(?:[4-6]|[7-9](?:\d[1-9]|[1-9]\d)))(?:(\d{2})(\d{2}))$(*MARK:2)|(?=(?:[4-6]|[7-9](?:\d[1-9]|[1-9]\d)))(?:(\d{4})(\d{2,7}))$(*MARK:3)|(?=(?:800))(?:(\d{3})(\d{1})(\d{6}))$(*MARK:4)|(?=(?:900))(?:(\d{3})(\d{3,4})(\d{4}))$(*MARK:5))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
