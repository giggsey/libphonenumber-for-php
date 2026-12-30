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
class PhoneNumberMetadata_OM extends PhoneMetadata
{
    protected const ID = 'OM';
    protected const COUNTRY_CODE = 968;
    protected const GENERAL_DESC = ['(?:1505|[279]\d{3}|500)\d{4}|800\d{5,6}', null, [7, 8, 9], []];
    protected const MOBILE = ['(?:1505|90[1-9]\d)\d{4}|(?:7[124-9]|9[1-9])\d{6}', '92123456', [8], []];
    protected const PREMIUM_RATE = ['900\d{5}', '90012345', [8], []];
    protected const FIXED_LINE = ['2[1-6]\d{6}', '23123456', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4,6})', '$1 $2', ['[58]'], null, null, false],
        ['(\d{2})(\d{6})', '$1 $2', ['2'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[179]'], null, null, false],
    ];

    protected const TOLL_FREE = ['8007\d{4,5}|(?:500|800[05])\d{4}', '80071234', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:1505|[279]\d{3}|500)\d{4}|800\d{5,6})$)(?:(?:8007\d{4,5}|(?:500|800[05])\d{4})$(*MARK:3))/',
        '/^(?=(?:(?:1505|[279]\d{3}|500)\d{4}|800\d{5,6})$)(?:(?:900\d{5})$(*MARK:4)|(?:8007\d{4,5}|(?:500|800[05])\d{4})$(*MARK:3)|(?=(?:2[1-6]\d{6})$)(?:(?:1505|90[1-9]\d)\d{4}|(?:7[124-9]|9[1-9])\d{6})$(*MARK:2)|(?:2[1-6]\d{6})$(*MARK:0)|(?:(?:1505|90[1-9]\d)\d{4}|(?:7[124-9]|9[1-9])\d{6})$(*MARK:1))/',
        '/^(?=(?:(?:1505|[279]\d{3}|500)\d{4}|800\d{5,6})$)(?:(?:8007\d{4,5}|(?:500|800[05])\d{4})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[58]))(?:(\d{3})(\d{4,6}))$(*MARK:0)|(?=(?:2))(?:(\d{2})(\d{6}))$(*MARK:1)|(?=(?:[179]))(?:(\d{4})(\d{4}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mobileNumberPortableRegion = true;
}
