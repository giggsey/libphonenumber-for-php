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
class PhoneNumberMetadata_GF extends PhoneMetadata
{
    protected const ID = 'GF';
    protected const COUNTRY_CODE = 594;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:694\d|7093)\d{5}|(?:59|[89]\d)\d{7}', null, [9], []];
    protected const MOBILE = ['(?:694(?:[0-249]\d|3[0-8])|7093[0-3])\d{4}', '694201234', [], []];
    protected const PREMIUM_RATE = ['8[129]\d{7}', '890123456', [], []];

    protected const FIXED_LINE = [
        '(?:59(?:4(?:[02-49]\d|1[0-5]|5[6-9]|6[0-3]|80)|88\d)|80[6-9]\d\d)\d{4}',
        '594101234',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[5-7]|80[6-9]|9[47]'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[89]'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = ['80[0-5]\d{6}', '800012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['9(?:(?:396|76\d)\d|476[0-6])\d{4}', '976012345', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:694\d|7093)\d{5}|(?:59|[89]\d)\d{7})$)(?:(?:8[129]\d{7})$(*MARK:4)|(?:80[0-5]\d{6})$(*MARK:3)|(?:9(?:(?:396|76\d)\d|476[0-6])\d{4})$(*MARK:6)|(?=(?:(?:59(?:4(?:[02-49]\d|1[0-5]|5[6-9]|6[0-3]|80)|88\d)|80[6-9]\d\d)\d{4})$)(?:(?:694(?:[0-249]\d|3[0-8])|7093[0-3])\d{4})$(*MARK:2)|(?:(?:59(?:4(?:[02-49]\d|1[0-5]|5[6-9]|6[0-3]|80)|88\d)|80[6-9]\d\d)\d{4})$(*MARK:0)|(?:(?:694(?:[0-249]\d|3[0-8])|7093[0-3])\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[5-7]|80[6-9]|9[47]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[89]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
