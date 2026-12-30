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
class PhoneNumberMetadata_MD extends PhoneMetadata
{
    protected const ID = 'MD';
    protected const COUNTRY_CODE = 373;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[235-7]\d|[89]0)\d{6}', null, [8], []];
    protected const MOBILE = ['562\d{5}|(?:6\d|7[16-9])\d{6}', '62112345', [], []];
    protected const PREMIUM_RATE = ['90[056]\d{5}', '90012345', [], []];
    protected const FIXED_LINE = ['(?:(?:2[1-9]|3[1-79])\d|5(?:33|5[257]))\d{5}', '22212345', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{5})', '$1 $2', ['[89]'], '0$1', null, false, '0$1 $2'],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['22|3'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{3})(\d{2})(\d{3})', '$1 $2 $3', ['[25-7]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['800\d{5}', '80012345', [], []];
    protected const SHARED_COST = ['808\d{5}', '80812345', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['3[08]\d{6}', '30123456', [], []];
    protected const PAGER = [];
    protected const UAN = ['803\d{5}', '80312345', [], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[235-7]\d|[89]0)\d{6})$)(?:(?:90[056]\d{5})$(*MARK:4)|(?:800\d{5})$(*MARK:3)|(?:808\d{5})$(*MARK:5)|(?:3[08]\d{6})$(*MARK:6)|(?:803\d{5})$(*MARK:9)|(?=(?:(?:(?:2[1-9]|3[1-79])\d|5(?:33|5[257]))\d{5})$)(?:562\d{5}|(?:6\d|7[16-9])\d{6})$(*MARK:2)|(?:(?:(?:2[1-9]|3[1-79])\d|5(?:33|5[257]))\d{5})$(*MARK:0)|(?:562\d{5}|(?:6\d|7[16-9])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[89]))(?:(\d{3})(\d{5}))$(*MARK:0)|(?=(?:22|3))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:1)|(?=(?:[25-7]))(?:(\d{3})(\d{2})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
