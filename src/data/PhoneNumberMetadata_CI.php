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
class PhoneNumberMetadata_CI extends PhoneMetadata
{
    protected const ID = 'CI';
    protected const COUNTRY_CODE = 225;
    protected const GENERAL_DESC = ['[02]\d{9}', null, [10], []];
    protected const MOBILE = ['0[157]\d{8}', '0123456789', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '2(?:[15]\d{3}|7(?:2(?:0[23]|1[2357]|2[245]|3[45]|4[3-5])|3(?:06|1[69]|[2-6]7)))\d{5}',
        '2123456789',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d)(\d{5})', '$1 $2 $3 $4', ['2'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{4})', '$1 $2 $3 $4', ['0'], null, null, false],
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
        10 => '/^(?=(?:[02]\d{9})$)(?:(?=(?:2(?:[15]\d{3}|7(?:2(?:0[23]|1[2357]|2[245]|3[45]|4[3-5])|3(?:06|1[69]|[2-6]7)))\d{5})$)(?:0[157]\d{8})$(*MARK:2)|(?:2(?:[15]\d{3}|7(?:2(?:0[23]|1[2357]|2[245]|3[45]|4[3-5])|3(?:06|1[69]|[2-6]7)))\d{5})$(*MARK:0)|(?:0[157]\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:2))(?:(\d{2})(\d{2})(\d)(\d{5}))$(*MARK:0)|(?=(?:0))(?:(\d{2})(\d{2})(\d{2})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
