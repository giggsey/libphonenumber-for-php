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
class PhoneNumberMetadataForTesting_CO extends PhoneMetadata
{
    protected const ID = 'CO';
    protected const COUNTRY_CODE = 57;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:60|3\d)\d{8}', null, [10], []];
    protected const MOBILE = ['3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7}', '3211234567', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['60\d{8}', '6012345678', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{7})', '$1 $2', ['6'], '($1)', '0$CC $1', false, '($1) $2'],
        ['(\d{3})(\d{7})', '$1 $2', ['3'], null, '0$CC $1', false],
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
        10 => '/^(?=(?:(?:60|3\d)\d{8})$)(?:(?=(?:60\d{8})$)(?:3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7})$(*MARK:2)|(?:60\d{8})$(*MARK:0)|(?:3(?:0[0-5]|1\d|2[0-3]|5[01]|70)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:6))(?:(\d{3})(\d{7}))$(*MARK:0)|(?=(?:3))(?:(\d{3})(\d{7}))$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0(4(?:[14]4|56)|[579])?';
    protected ?string $internationalPrefix = '';
    protected bool $mobileNumberPortableRegion = true;
}
