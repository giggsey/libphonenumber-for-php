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
class PhoneNumberMetadata_TM extends PhoneMetadata
{
    protected const ID = 'TM';
    protected const COUNTRY_CODE = 993;
    protected const NATIONAL_PREFIX = '8';
    protected const GENERAL_DESC = ['[1-7]\d{7}', null, [8], []];
    protected const MOBILE = ['(?:6\d|7[12])\d{6}', '66123456', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '(?:1(?:2\d|3[1-9])|2(?:22|4[0-35-8])|3(?:22|4[03-9])|4(?:22|3[128]|4\d|6[15])|5(?:22|5[7-9]|6[014-689]))\d{5}',
        '12345678',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2-$3-$4', ['12'], '(8 $1)', null, false, '(8 $1) $2-$3-$4'],
        ['(\d{3})(\d)(\d{2})(\d{2})', '$1 $2-$3-$4', ['[1-5]'], '(8 $1)', null, false, '(8 $1) $2-$3-$4'],
        ['(\d{2})(\d{6})', '$1 $2', ['[67]'], '8 $1', null, false, '8 $1 $2'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[1-7]\d{7})$)(?:(?=(?:(?:1(?:2\d|3[1-9])|2(?:22|4[0-35-8])|3(?:22|4[03-9])|4(?:22|3[128]|4\d|6[15])|5(?:22|5[7-9]|6[014-689]))\d{5})$)(?:(?:6\d|7[12])\d{6})$(*MARK:2)|(?:(?:1(?:2\d|3[1-9])|2(?:22|4[0-35-8])|3(?:22|4[03-9])|4(?:22|3[128]|4\d|6[15])|5(?:22|5[7-9]|6[014-689]))\d{5})$(*MARK:0)|(?:(?:6\d|7[12])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:12))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[1-5]))(?:(\d{3})(\d)(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[67]))(?:(\d{2})(\d{6}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '8';
    protected ?string $internationalPrefix = '810';
    protected ?string $preferredInternationalPrefix = '8~10';
}
