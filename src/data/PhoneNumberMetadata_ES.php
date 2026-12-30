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
class PhoneNumberMetadata_ES extends PhoneMetadata
{
    protected const ID = 'ES';
    protected const COUNTRY_CODE = 34;
    protected const GENERAL_DESC = ['400\d{6}|(?:51|[6-9]\d)\d{7}', null, [9], []];
    protected const MOBILE = ['9(?:6906(?:09|10)|7390\d\d)\d\d|(?:6\d|7[1-48])\d{7}', '612345678', [], []];
    protected const PREMIUM_RATE = ['80[367]\d{6}', '803123456', [], []];

    protected const FIXED_LINE = [
        '96906(?:0[0-8]|1[1-9]|[2-9]\d)\d\d|9(?:69(?:0[0-57-9]|[1-9]\d)|73(?:[0-8]\d|9[1-9]))\d{4}|(?:400|8(?:[1356]\d|[28][0-8]|[47][1-9])|9(?:[135]\d|[268][0-8]|4[1-9]|7[124-9]))\d{6}',
        '810123456',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})', '$1', ['905', '905[124578]'], null, null, false],
        ['(\d{6})', '$1', ['[79]9'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[89]00'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[4-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['[89]00\d{6}', '800123456', [], []];
    protected const SHARED_COST = ['90[12]\d{6}', '901123456', [], []];
    protected const PERSONAL_NUMBER = ['70\d{7}', '701234567', [], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = ['51\d{7}', '511234567', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[89]00'], null, null, false],
        ['(\d{3})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[4-9]'], null, null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:400\d{6}|(?:51|[6-9]\d)\d{7})$)(?:(?:80[367]\d{6})$(*MARK:4)|(?:[89]00\d{6})$(*MARK:3)|(?:90[12]\d{6})$(*MARK:5)|(?:70\d{7})$(*MARK:7)|(?:51\d{7})$(*MARK:9)|(?=(?:96906(?:0[0-8]|1[1-9]|[2-9]\d)\d\d|9(?:69(?:0[0-57-9]|[1-9]\d)|73(?:[0-8]\d|9[1-9]))\d{4}|(?:400|8(?:[1356]\d|[28][0-8]|[47][1-9])|9(?:[135]\d|[268][0-8]|4[1-9]|7[124-9]))\d{6})$)(?:9(?:6906(?:09|10)|7390\d\d)\d\d|(?:6\d|7[1-48])\d{7})$(*MARK:2)|(?:96906(?:0[0-8]|1[1-9]|[2-9]\d)\d\d|9(?:69(?:0[0-57-9]|[1-9]\d)|73(?:[0-8]\d|9[1-9]))\d{4}|(?:400|8(?:[1356]\d|[28][0-8]|[47][1-9])|9(?:[135]\d|[268][0-8]|4[1-9]|7[124-9]))\d{6})$(*MARK:0)|(?:9(?:6906(?:09|10)|7390\d\d)\d\d|(?:6\d|7[1-48])\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:905[124578]))(?:(\d{4}))$(*MARK:0)|(?=(?:[79]9))(?:(\d{6}))$(*MARK:1)|(?=(?:[89]00))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:[4-9]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:3))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[89]00))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[4-9]))(?:(\d{3})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
