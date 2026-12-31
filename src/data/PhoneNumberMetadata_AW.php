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
class PhoneNumberMetadata_AW extends PhoneMetadata
{
    protected const ID = 'AW';
    protected const COUNTRY_CODE = 297;
    protected const GENERAL_DESC = ['(?:[25-79]\d\d|800)\d{4}', null, [7], []];

    protected const MOBILE = [
        '(?:290|5[69]\d|6(?:[03]0|22|4[0-2]|[69]\d)|7(?:[34]\d|7[07])|9(?:6[45]|9[4-8]))\d{4}',
        '5601234',
        [],
        [],
    ];

    protected const PREMIUM_RATE = ['900\d{4}', '9001234', [], []];
    protected const FIXED_LINE = ['5(?:2\d|8[1-9])\d{4}', '5212345', [], []];
    protected const NUMBER_FORMAT = [['(\d{3})(\d{4})', '$1 $2', ['[25-9]'], null, null, false]];
    protected const TOLL_FREE = ['800\d{4}', '8001234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['(?:28\d|501)\d{4}', '5011234', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[25-79]\d\d|800)\d{4})$)(?:(?:900\d{4})$(*MARK:4)|(?:800\d{4})$(*MARK:3)|(?:(?:28\d|501)\d{4})$(*MARK:6)|(?=(?:5(?:2\d|8[1-9])\d{4})$)(?:(?:290|5[69]\d|6(?:[03]0|22|4[0-2]|[69]\d)|7(?:[34]\d|7[07])|9(?:6[45]|9[4-8]))\d{4})$(*MARK:2)|(?:5(?:2\d|8[1-9])\d{4})$(*MARK:0)|(?:(?:290|5[69]\d|6(?:[03]0|22|4[0-2]|[69]\d)|7(?:[34]\d|7[07])|9(?:6[45]|9[4-8]))\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[25-9]))(?:(\d{3})(\d{4}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
