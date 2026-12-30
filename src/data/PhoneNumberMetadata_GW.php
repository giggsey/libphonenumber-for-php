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
class PhoneNumberMetadata_GW extends PhoneMetadata
{
    protected const ID = 'GW';
    protected const COUNTRY_CODE = 245;
    protected const GENERAL_DESC = ['[49]\d{8}|4\d{6}', null, [7, 9], []];
    protected const MOBILE = ['9(?:5\d|6[569]|77)\d{6}', '955012345', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['443\d{6}', '443201234', [9], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['40'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[49]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['40\d{5}', '4012345', [7], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:[49]\d{8}|4\d{6})$)(?:(?:40\d{5})$(*MARK:6))/',
        9 => '/^(?=(?:[49]\d{8}|4\d{6})$)(?:(?=(?:443\d{6})$)(?:9(?:5\d|6[569]|77)\d{6})$(*MARK:2)|(?:443\d{6})$(*MARK:0)|(?:9(?:5\d|6[569]|77)\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:40))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[49]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
