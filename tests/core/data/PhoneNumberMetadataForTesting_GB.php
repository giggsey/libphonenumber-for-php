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
class PhoneNumberMetadataForTesting_GB extends PhoneMetadata
{
    protected const ID = 'GB';
    protected const COUNTRY_CODE = 44;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['\d{10}', null, [9, 10], [6, 7, 8]];
    protected const MOBILE = ['7[1-57-9]\d{8}', '7123456789', [10], []];
    protected const PREMIUM_RATE = ['9[018]\d{8}', '9023456789', [10], []];
    protected const FIXED_LINE = ['[1-6]\d{9}', '3123456789', [], [6, 7, 8]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', ['[1-59]|[78]0'], '(0$1)', null, false, '(0$1) $2 $3'],
        ['(\d)(\d{3})(\d{3})(\d{3})', '$1 $2 $3 $4', ['6'], '(0$1)', null, false, '(0$1) $2 $3 $4'],
        ['(\d{4})(\d{3})(\d{3})', '$1 $2 $3', ['7[1-57-9]'], '(0$1)', null, false, '(0$1) $2 $3'],
        ['(\d{3})(\d{3})(\d{4})', '$1 $2 $3', ['8[47]'], '(0$1)', null, false, '(0$1) $2 $3'],
    ];

    protected const TOLL_FREE = ['80\d{8}', '8023456789', [10], []];
    protected const SHARED_COST = ['8(?:4[3-5]|7[0-2])\d{7}', '8433456789', [10], []];
    protected const PERSONAL_NUMBER = ['70\d{8}', '7033456789', [10], []];
    protected const VOIP = ['56\d{8}', '5633456789', [10], []];
    protected const PAGER = ['76\d{8}', '7623456789', [10], []];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:\d{10})$)(?:(?:[1-6]\d{9})$(*MARK:0))/',
        '/^(?=(?:\d{10})$)(?:(?:9[018]\d{8})$(*MARK:4)|(?:80\d{8})$(*MARK:3)|(?:8(?:4[3-5]|7[0-2])\d{7})$(*MARK:5)|(?:56\d{8})$(*MARK:6)|(?:70\d{8})$(*MARK:7)|(?:76\d{8})$(*MARK:8)|(?=(?:[1-6]\d{9})$)(?:7[1-57-9]\d{8})$(*MARK:2)|(?:[1-6]\d{9})$(*MARK:0)|(?:7[1-57-9]\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[1-59]|[78]0))(?:(\d{2})(\d{4})(\d{4}))$(*MARK:0)|(?=(?:6))(?:(\d)(\d{3})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:7[1-57-9]))(?:(\d{4})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:8[47]))(?:(\d{3})(\d{3})(\d{4}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
