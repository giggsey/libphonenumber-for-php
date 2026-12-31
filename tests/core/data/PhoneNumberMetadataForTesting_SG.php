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
class PhoneNumberMetadataForTesting_SG extends PhoneMetadata
{
    protected const ID = 'SG';
    protected const COUNTRY_CODE = 65;
    protected const GENERAL_DESC = ['[13689]\d{7,10}', null, [8, 10, 11], []];
    protected const MOBILE = ['[89]\d{7}', '81234567', [8], []];
    protected const PREMIUM_RATE = ['1900\d{7}', '19001234567', [11], []];
    protected const FIXED_LINE = ['[36]\d{7}', '31234567', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['[369]|8[1-9]'], null, null, false],
        ['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['1[89]'], null, null, false],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['800'], null, null, false],
    ];

    protected const TOLL_FREE = ['1?800\d{7}', '8001234567', [10, 11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[13689]\d{7,10})$)(?:(?=(?:[36]\d{7})$)(?:[89]\d{7})$(*MARK:2)|(?:[36]\d{7})$(*MARK:0)|(?:[89]\d{7})$(*MARK:1))/',
        10 => '/^(?=(?:[13689]\d{7,10})$)(?:(?:1?800\d{7})$(*MARK:3))/',
        11 => '/^(?=(?:[13689]\d{7,10})$)(?:(?:1900\d{7})$(*MARK:4)|(?:1?800\d{7})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[369]|8[1-9]))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:1[89]))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:800))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '777777';
    protected ?string $internationalPrefix = '0[0-3][0-9]';
}
