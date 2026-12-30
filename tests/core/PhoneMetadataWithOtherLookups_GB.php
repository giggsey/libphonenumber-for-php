<?php

declare(strict_types=1);

namespace libphonenumber\Tests\core;

use libphonenumber\PhoneMetadata;

/**
 * Metadata with lookups that disagree with its descriptions and formats. The build never makes
 * that, but in a test it shows which of the two a result came from. This is what they say about a
 * number of ten digits:
 *
 * | First digit | Its description | The lookup | The first format that fits | The lookup |
 * | ----------- | --------------- | ---------- | -------------------------- | ---------- |
 * | 2           | FIXED_LINE      | MOBILE     | the first                  | the second |
 * | 3           | none            | TOLL_FREE  | the first                  | none       |
 * | 7           | MOBILE          | none       | the first                  | the first  |
 *
 * @internal
 */
class PhoneMetadataWithOtherLookups_GB extends PhoneMetadata
{
    protected const ID = 'GB';
    protected const COUNTRY_CODE = 44;
    protected const NATIONAL_PREFIX = '0';

    protected const GENERAL_DESC = ['\d{10}', null, [10], [7]];
    protected const FIXED_LINE = ['2\d{9}', '2012345678', [], []];
    protected const MOBILE = ['7\d{9}', '7012345678', [], []];
    protected const PREMIUM_RATE = [];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];

    protected const NUMBER_FORMAT = [
        ['(\d{5})(\d{5})', '$1 $2', [], '0$1', null, null, '[0$1] $2'],
        ['(\d{2})(\d{4})(\d{4})', '$1 $2 $3', [], '0$1', null, null, '[0$1] $2 $3'],
    ];
    protected const INTL_NUMBER_FORMAT = [
        ['(\d{3})(\d{7})', '$1 $2', [], null, null, null],
        ['(\d)(\d{9})', '$1 $2', [], null, null, null],
    ];

    protected const NUMBER_TYPE_PATTERNS = [10 => '/^(?:2\d{9}$(*MARK:1)|3\d{9}$(*MARK:3))/'];
    protected const NUMBER_FORMAT_CHOICE = '/^(?:7\d{9}$(*MARK:0)|2\d{9}$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:7\d{9}$(*MARK:0)|2\d{9}$(*MARK:1))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
