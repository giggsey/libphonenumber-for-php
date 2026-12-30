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
class PhoneNumberMetadataForTesting_UZ extends PhoneMetadata
{
    protected const ID = 'UZ';
    protected const COUNTRY_CODE = 998;
    protected const NATIONAL_PREFIX = '8';
    protected const GENERAL_DESC = ['[69]\d{8}', null, [9], [7]];
    protected const MOBILE = ['9[0-57-9]\d{7}', '912345678', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['6122\d{5}', '662345678', [], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[679]'], '8 $1', null, false, '8 $1 $2 $3 $4'],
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
        9 => '/^(?=(?:[69]\d{8})$)(?:(?=(?:6122\d{5})$)(?:9[0-57-9]\d{7})$(*MARK:2)|(?:6122\d{5})$(*MARK:0)|(?:9[0-57-9]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[679]))(?:(\d{2})(\d{3})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '8';
    protected ?string $internationalPrefix = '810';
    protected ?string $preferredInternationalPrefix = '8~10';
}
