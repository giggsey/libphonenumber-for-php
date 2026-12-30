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
class PhoneNumberMetadata_CV extends PhoneMetadata
{
    protected const ID = 'CV';
    protected const COUNTRY_CODE = 238;
    protected const GENERAL_DESC = ['(?:[2-59]\d\d|800)\d{4}', null, [7], []];
    protected const MOBILE = ['(?:36|5[1-37-9]|9\d)\d{5}', '9911234', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2(?:2[1-7]|3[0-8]|4[12]|5[1256]|6\d|7[1-3]|8[1-5])\d{4}', '2211234', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{2})(\d{2})', '$1 $2 $3', ['[2-589]'], null, null, false]];
    protected const TOLL_FREE = ['800\d{4}', '8001234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:3[3-5]|4[356])\d{5}', '3401234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[2-59]\d\d|800)\d{4})$)(?:(?:800\d{4})$(*MARK:3)|(?:(?:3[3-5]|4[356])\d{5})$(*MARK:6)|(?=(?:2(?:2[1-7]|3[0-8]|4[12]|5[1256]|6\d|7[1-3]|8[1-5])\d{4})$)(?:(?:36|5[1-37-9]|9\d)\d{5})$(*MARK:2)|(?:2(?:2[1-7]|3[0-8]|4[12]|5[1256]|6\d|7[1-3]|8[1-5])\d{4})$(*MARK:0)|(?:(?:36|5[1-37-9]|9\d)\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-589]))(?:(\d{3})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '0';
}
