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
class PhoneNumberMetadata_883 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 883;
    protected const GENERAL_DESC = ['(?:[1-4]\d|51)\d{6,10}', null, [8, 9, 10, 11, 12], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{2,8})', '$1 $2 $3', ['[14]|2[24-689]|3[02-689]|51[24-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['510'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['21'], null, null, false],
        ['(\d{4})(\d{4})(\d{4})', '$1 $2 $3', ['51[13]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})(\d{3})', '$1 $2 $3 $4', ['[235]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];

    protected const VOIP = [
        '(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9}',
        '510012345',
        [],
        [],
    ];

    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[1-4]\d|51)\d{6,10})$)(?:(?:(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9})$(*MARK:6))/',
        '/^(?=(?:(?:[1-4]\d|51)\d{6,10})$)(?:(?:(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9})$(*MARK:6))/',
        '/^(?=(?:(?:[1-4]\d|51)\d{6,10})$)(?:(?:(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9})$(*MARK:6))/',
        '/^(?=(?:(?:[1-4]\d|51)\d{6,10})$)(?:(?:(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9})$(*MARK:6))/',
        '/^(?=(?:(?:[1-4]\d|51)\d{6,10})$)(?:(?:(?:2(?:00\d\d|10)|(?:370[1-9]|51\d0)\d)\d{7}|51(?:00\d{5}|[24-9]0\d{4,7})|(?:1[0-79]|2[24-689]|3[02-689]|4[0-4])0\d{5,9})$(*MARK:6))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[14]|2[24-689]|3[02-689]|51[24-9]))(?:(\d{3})(\d{3})(\d{2,8}))$(*MARK:0)|(?=(?:510))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:21))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2)|(?=(?:51[13]))(?:(\d{4})(\d{4})(\d{4}))$(*MARK:3)|(?=(?:[235]))(?:(\d{3})(\d{3})(\d{3})(\d{3}))$(*MARK:4))/';

    protected ?string $internationalPrefix = '';
    protected bool $sameMobileAndFixedLinePattern = true;
}
