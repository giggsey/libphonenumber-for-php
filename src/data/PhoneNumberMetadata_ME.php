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
class PhoneNumberMetadata_ME extends PhoneMetadata
{
    protected const ID = 'ME';
    protected const COUNTRY_CODE = 382;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:20|[3-79]\d)\d{6}|80\d{6,7}', null, [8, 9], [6]];
    protected const MOBILE = ['6(?:[07-9]\d|3[024]|6[0-25])\d{5}', '60123456', [8], []];
    protected const PREMIUM_RATE = ['9(?:4[1568]|5[178])\d{5}', '94515151', [8], []];

    protected const FIXED_LINE = [
        '(?:20[2-8]|3(?:[0-2][2-7]|3[24-7])|4(?:0[2-467]|1[2467])|5(?:0[2467]|1[24-7]|2[2-467]))\d{5}',
        '30234567',
        [8],
        [6],
    ];

    protected const NUMBER_FORMAT = [['(\d{2})(\d{3})(\d{3,4})', '$1 $2 $3', ['[2-9]'], '0$1', null, false, '0$1 $2 $3']];
    protected const TOLL_FREE = ['80(?:[0-2578]|9\d)\d{5}', '80080002', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['78[1-49]\d{5}', '78108780', [8], []];
    protected const PAGER = [];
    protected const UAN = ['77[1-9]\d{5}', '77273012', [8], []];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:20|[3-79]\d)\d{6}|80\d{6,7})$)(?:(?:9(?:4[1568]|5[178])\d{5})$(*MARK:4)|(?:80(?:[0-2578]|9\d)\d{5})$(*MARK:3)|(?:78[1-49]\d{5})$(*MARK:6)|(?:77[1-9]\d{5})$(*MARK:9)|(?=(?:(?:20[2-8]|3(?:[0-2][2-7]|3[24-7])|4(?:0[2-467]|1[2467])|5(?:0[2467]|1[24-7]|2[2-467]))\d{5})$)(?:6(?:[07-9]\d|3[024]|6[0-25])\d{5})$(*MARK:2)|(?:(?:20[2-8]|3(?:[0-2][2-7]|3[24-7])|4(?:0[2-467]|1[2467])|5(?:0[2467]|1[24-7]|2[2-467]))\d{5})$(*MARK:0)|(?:6(?:[07-9]\d|3[024]|6[0-25])\d{5})$(*MARK:1))/',
        '/^(?=(?:(?:20|[3-79]\d)\d{6}|80\d{6,7})$)(?:(?:80(?:[0-2578]|9\d)\d{5})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-9]))(?:(\d{2})(\d{3})(\d{3,4}))$(*MARK:0))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
