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
class PhoneNumberMetadata_AF extends PhoneMetadata
{
    protected const ID = 'AF';
    protected const COUNTRY_CODE = 93;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['[2-7]\d{8}', null, [9], [7]];
    protected const MOBILE = ['7\d{8}', '701234567', [], [7]];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:[25][0-8]|[34][0-4]|6[0-5])[2-9]\d{6}', '234567890', [], [7]];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[1-9]'], null, null, false],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[2-7]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];
    protected const INTL_NUMBER_FORMAT = [['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[2-7]'], '0$1', null, false]];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:[2-7]\d{8})$)(?:(?=(?:(?:[25][0-8]|[34][0-4]|6[0-5])[2-9]\d{6})$)(?:7\d{8})$(*MARK:2)|(?:(?:[25][0-8]|[34][0-4]|6[0-5])[2-9]\d{6})$(*MARK:0)|(?:7\d{8})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[1-9]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[2-7]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-7]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
