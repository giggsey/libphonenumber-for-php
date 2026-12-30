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
class PhoneNumberMetadataForTesting_BY extends PhoneMetadata
{
    protected const ID = 'BY';
    protected const COUNTRY_CODE = 375;
    protected const NATIONAL_PREFIX = '8';
    protected const GENERAL_DESC = ['[1-9]\d{5}', null, [6], []];
    protected const MOBILE = [];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['[1-9]\d{5}', '112345', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})', '$1', ['[1-8]'], '8 $1', null, false, '8 $1'],
        ['(\d{2})(\d{3})', '$1 $2', ['[1-8]'], '8$1', null, false, '8$1 $2'],
        ['(\d{3})(\d{3})', '$1 $2', ['[1-8]'], '8 $1', null, false, '8 $1 $2'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const NUMBER_TYPE_PATTERNS = [6 => '/^(?=(?:[1-9]\d{5})$)(?:(?:[1-9]\d{5})$(*MARK:0))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[1-8]))(?:(\d{4}))$(*MARK:0)|(?=(?:[1-8]))(?:(\d{2})(\d{3}))$(*MARK:1)|(?=(?:[1-8]))(?:(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '80?|99999';
    protected ?string $internationalPrefix = '810';
}
