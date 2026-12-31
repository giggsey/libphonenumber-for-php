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
class PhoneNumberMetadata_GY extends PhoneMetadata
{
    protected const ID = 'GY';
    protected const COUNTRY_CODE = 592;
    protected const GENERAL_DESC = ['(?:[2-8]\d{3}|9008)\d{3}', null, [7], []];
    protected const MOBILE = ['(?:6\d\d|7(?:[0-6]\d|7[089]|8[016-9]))\d{4}', '6091234', [], []];
    protected const PREMIUM_RATE = ['9008\d{3}', '9008123', [], []];

    protected const FIXED_LINE = [
        '(?:2(?:1[6-9]|2[0-35-9]|3[1-4]|5[3-9]|6\d|7[0-79])|3(?:2[25-9]|3\d)|4(?:4[0-24]|5[56])|5(?:0[0-6]|1[0-256])|77[1-57])\d{4}',
        '2201234',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[2-9]'], null, null, false]];
    protected const TOLL_FREE = ['(?:289|8(?:00|6[28]|88|99))\d{4}', '2891234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[2-8]\d{3}|9008)\d{3})$)(?:(?:9008\d{3})$(*MARK:4)|(?:(?:289|8(?:00|6[28]|88|99))\d{4})$(*MARK:3)|(?=(?:(?:2(?:1[6-9]|2[0-35-9]|3[1-4]|5[3-9]|6\d|7[0-79])|3(?:2[25-9]|3\d)|4(?:4[0-24]|5[56])|5(?:0[0-6]|1[0-256])|77[1-57])\d{4})$)(?:(?:6\d\d|7(?:[0-6]\d|7[089]|8[016-9]))\d{4})$(*MARK:2)|(?:(?:2(?:1[6-9]|2[0-35-9]|3[1-4]|5[3-9]|6\d|7[0-79])|3(?:2[25-9]|3\d)|4(?:4[0-24]|5[56])|5(?:0[0-6]|1[0-256])|77[1-57])\d{4})$(*MARK:0)|(?:(?:6\d\d|7(?:[0-6]\d|7[089]|8[016-9]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-9]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '001';
}
