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
class PhoneNumberMetadata_ML extends PhoneMetadata
{
    protected const ID = 'ML';
    protected const COUNTRY_CODE = 223;
    protected const GENERAL_DESC = ['[24-9]\d{7}', null, [8], []];
    protected const MOBILE = ['2(?:0(?:01|79)|17\d)\d{4}|(?:5[0-3]|[679]\d|8[2-59])\d{6}', '65012345', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '2(?:07[0-8]|12[67])\d{4}|(?:2(?:02|1[4-689])|4(?:0[0-4]|4[1-69]))\d{5}',
        '20212345',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{4})', '$1', ['67[057-9]|74[045]', '67(?:0[09]|[59]9|77|8[89])|74(?:0[02]|44|55)'], null, null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[24-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['80\d{6}', '80012345', [], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['80\d{6}', null, [], []];
    protected const INTL_NUMBER_FORMAT = [['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[24-9]'], null, null, false]];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:[24-9]\d{7})$)(?:(?:80\d{6})$(*MARK:3)|(?=(?:2(?:07[0-8]|12[67])\d{4}|(?:2(?:02|1[4-689])|4(?:0[0-4]|4[1-69]))\d{5})$)(?:2(?:0(?:01|79)|17\d)\d{4}|(?:5[0-3]|[679]\d|8[2-59])\d{6})$(*MARK:2)|(?:2(?:07[0-8]|12[67])\d{4}|(?:2(?:02|1[4-689])|4(?:0[0-4]|4[1-69]))\d{5})$(*MARK:0)|(?:2(?:0(?:01|79)|17\d)\d{4}|(?:5[0-3]|[679]\d|8[2-59])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:67(?:0[09]|[59]9|77|8[89])|74(?:0[02]|44|55)))(?:(\d{4}))$(*MARK:0)|(?=(?:[24-9]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[24-9]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0))/';

    protected ?string $internationalPrefix = '00';
}
