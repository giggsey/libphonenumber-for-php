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
class PhoneNumberMetadata_870 extends PhoneMetadata
{
    protected const ID = '001';
    protected const COUNTRY_CODE = 870;
    protected const GENERAL_DESC = ['7\d{11}|[235-7]\d{8}', null, [9, 12], []];
    protected const MOBILE = ['(?:[356]|774[45])\d{8}|7[6-8]\d{7}', '301234567', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = [];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[235-7]'], null, null, false]];
    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['2\d{8}', '201234567', [9], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:7\d{11}|[235-7]\d{8})$)(?:(?:2\d{8})$(*MARK:6)|(?:(?:[356]|774[45])\d{8}|7[6-8]\d{7})$(*MARK:1))/',
        12 => '/^(?=(?:7\d{11}|[235-7]\d{8})$)(?:(?:(?:[356]|774[45])\d{8}|7[6-8]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[235-7]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '';
}
