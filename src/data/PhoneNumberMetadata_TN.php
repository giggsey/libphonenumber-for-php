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
class PhoneNumberMetadata_TN extends PhoneMetadata
{
    protected const ID = 'TN';
    protected const COUNTRY_CODE = 216;
    protected const GENERAL_DESC = ['[2-57-9]\d{7}', null, [8], []];

    protected const MOBILE = [
        '3(?:001|[12]40)\d{4}|(?:(?:[259]\d|4[0-8])\d|3(?:1[1-35]|6[0-4]|91))\d{5}',
        '20123456',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['88\d{6}', '88123456', [], []];
    protected const FIXED_LINE = ['81200\d{3}|(?:3[0-2]|7\d)\d{6}', '30010123', [], []];
    protected const NUMBER_FORMAT = [['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['[2-57-9]'], null, null, false]];
    protected const TOLL_FREE = ['8010\d{4}', '80101234', [], []];
    protected const SHARED_COST = ['8[12]10\d{4}', '81101234', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[2-57-9]\d{7})$)(?:(?:88\d{6})$(*MARK:4)|(?:8010\d{4})$(*MARK:3)|(?:8[12]10\d{4})$(*MARK:5)|(?=(?:81200\d{3}|(?:3[0-2]|7\d)\d{6})$)(?:3(?:001|[12]40)\d{4}|(?:(?:[259]\d|4[0-8])\d|3(?:1[1-35]|6[0-4]|91))\d{5})$(*MARK:2)|(?:81200\d{3}|(?:3[0-2]|7\d)\d{6})$(*MARK:0)|(?:3(?:001|[12]40)\d{4}|(?:(?:[259]\d|4[0-8])\d|3(?:1[1-35]|6[0-4]|91))\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-57-9]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
