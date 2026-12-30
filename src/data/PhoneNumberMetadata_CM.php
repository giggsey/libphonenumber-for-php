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
class PhoneNumberMetadata_CM extends PhoneMetadata
{
    protected const ID = 'CM';
    protected const COUNTRY_CODE = 237;
    protected const GENERAL_DESC = ['[26]\d{8}|88\d{6,7}', null, [8, 9], []];
    protected const MOBILE = ['(?:24[23]|6(?:[25-9]\d|4[0-2]))\d{6}', '671234567', [9], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:22|33)\d{6}', '222123456', [9], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['88'], null, null, false],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[26]|88'], null, null, false],
    ];

    protected const TOLL_FREE = ['88\d{6,7}', '88012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[26]\d{8}|88\d{6,7})$)(?:(?:88\d{6,7})$(*MARK:3))/',
        '/^(?=(?:[26]\d{8}|88\d{6,7})$)(?:(?:88\d{6,7})$(*MARK:3)|(?=(?:2(?:22|33)\d{6})$)(?:(?:24[23]|6(?:[25-9]\d|4[0-2]))\d{6})$(*MARK:2)|(?:2(?:22|33)\d{6})$(*MARK:0)|(?:(?:24[23]|6(?:[25-9]\d|4[0-2]))\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:88))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:[26]|88))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
