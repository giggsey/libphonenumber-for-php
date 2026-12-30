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
class PhoneNumberMetadata_LS extends PhoneMetadata
{
    protected const ID = 'LS';
    protected const COUNTRY_CODE = 266;
    protected const GENERAL_DESC = ['(?:[256]\d\d|800)\d{5}', null, [8], []];
    protected const MOBILE = ['[56]\d{7}', '50123456', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['2\d{7}', '22123456', [], []];
    protected const NUMBER_FORMAT = [['(\d{4})(\d{4})', '$1 $2', ['[2568]'], null, null, false]];
    protected const TOLL_FREE = ['800[1256]\d{4}', '80021234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[256]\d\d|800)\d{5})$)(?:(?:800[1256]\d{4})$(*MARK:3)|(?=(?:2\d{7})$)(?:[56]\d{7})$(*MARK:2)|(?:2\d{7})$(*MARK:0)|(?:[56]\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2568]))(?:(\d{4})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
