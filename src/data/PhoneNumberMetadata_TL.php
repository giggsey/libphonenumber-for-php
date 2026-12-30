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
class PhoneNumberMetadata_TL extends PhoneMetadata
{
    protected const ID = 'TL';
    protected const COUNTRY_CODE = 670;
    protected const GENERAL_DESC = ['7\d{7}|(?:[2-47]\d|[89]0)\d{5}', null, [7, 8], []];
    protected const MOBILE = ['7[2-8]\d{6}', '77212345', [8], []];
    protected const PREMIUM_RATE = ['90\d{5}', '9012345', [7], []];
    protected const FIXED_LINE = ['(?:2[1-5]|3[1-9]|4[1-4])\d{5}', '2112345', [7], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[2-489]|70'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['7'], null, null, false],
    ];

    protected const TOLL_FREE = ['80\d{5}', '8012345', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = ['70\d{5}', '7012345', [7], []];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:7\d{7}|(?:[2-47]\d|[89]0)\d{5})$)(?:(?:90\d{5})$(*MARK:4)|(?:80\d{5})$(*MARK:3)|(?:70\d{5})$(*MARK:7)|(?:(?:2[1-5]|3[1-9]|4[1-4])\d{5})$(*MARK:0))/',
        '/^(?=(?:7\d{7}|(?:[2-47]\d|[89]0)\d{5})$)(?:(?:7[2-8]\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-489]|70))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:7))(?:(\d{4})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
