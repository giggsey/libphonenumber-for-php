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
class PhoneNumberMetadataForTesting_AU extends PhoneMetadata
{
    protected const ID = 'AU';
    protected const COUNTRY_CODE = 61;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[1-578]\d{4,14}', null, [9, 10], []];
    protected const MOBILE = ['4\d{8}', '412345678', [9], []];
    protected const PREMIUM_RATE = ['190[0126]\d{6}', '1900123456', [10], []];
    protected const FIXED_LINE = ['[2378]\d{8}', '212345678', [9], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['1'], '$1', null, false, '$1 $2 $3'],
        ['(\d)(\d{4})(\d{4})', '$1 $2 $3', ['[2-478]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['1800\d{6}', '1800123456', [10], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[1-578]\d{4,14})$)(?:(?=(?:[2378]\d{8})$)(?:4\d{8})$(*MARK:2)|(?:[2378]\d{8})$(*MARK:0)|(?:4\d{8})$(*MARK:1))/',
        '/^(?=(?:[1-578]\d{4,14})$)(?:(?:190[0126]\d{6})$(*MARK:4)|(?:1800\d{6})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:1))(?:(\d{4})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[2-478]))(?:(\d)(\d{4})(\d{4}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '001[12]';
    protected ?string $preferredInternationalPrefix = '0011';
}
