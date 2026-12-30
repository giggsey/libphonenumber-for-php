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
class PhoneNumberMetadataForTesting_IT extends PhoneMetadata
{
    protected const ID = 'IT';
    protected const COUNTRY_CODE = 39;
    protected const GENERAL_DESC = ['[0389]\d{5,10}', null, [6, 9, 10, 11], []];
    protected const MOBILE = ['3\d{8,9}', '3123456789', [9, 10], []];
    protected const PREMIUM_RATE = ['89(?:2\d{3}|9\d{6})', '892123', [6, 9], []];
    protected const FIXED_LINE = ['0\d{9,10}', '0123456789', [10, 11], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['0[26]'], null, null, false],
        ['(\d{3})(\d{4})(\d{3,4})', '$1 $2 $3', ['0[13-57-9]'], null, null, false],
        ['(\d{3})(\d{3})(\d{3,4})', '$1 $2 $3', ['3'], null, null, false],
        ['(\d{3})(\d{3,6})', '$1 $2', ['8'], null, null, false],
    ];

    protected const TOLL_FREE = ['80(?:0\d{6}|3\d{3})', '800123456', [6, 9], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        6 => '/^(?=(?:[0389]\d{5,10})$)(?:(?:89(?:2\d{3}|9\d{6}))$(*MARK:4)|(?:80(?:0\d{6}|3\d{3}))$(*MARK:3))/',
        9 => '/^(?=(?:[0389]\d{5,10})$)(?:(?:89(?:2\d{3}|9\d{6}))$(*MARK:4)|(?:80(?:0\d{6}|3\d{3}))$(*MARK:3)|(?:3\d{8,9})$(*MARK:1))/',
        10 => '/^(?=(?:[0389]\d{5,10})$)(?:(?=(?:0\d{9,10})$)(?:3\d{8,9})$(*MARK:2)|(?:0\d{9,10})$(*MARK:0)|(?:3\d{8,9})$(*MARK:1))/',
        11 => '/^(?=(?:[0389]\d{5,10})$)(?:(?:0\d{9,10})$(*MARK:0))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:0[26]))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:0)|(?=(?:0[13-57-9]))(?:(\d{3})(\d{4})(\d{3,4}))$(*MARK:1)|(?=(?:3))(?:(\d{3})(\d{3})(\d{3,4}))$(*MARK:2)|(?=(?:8))(?:(\d{3})(\d{3,6}))$(*MARK:3))/';

    protected ?string $internationalPrefix = '00';
}
