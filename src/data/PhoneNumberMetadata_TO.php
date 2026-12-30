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
class PhoneNumberMetadata_TO extends PhoneMetadata
{
    protected const ID = 'TO';
    protected const COUNTRY_CODE = 676;
    protected const GENERAL_DESC = ['(?:0800|(?:[5-8]\d\d|999)\d)\d{3}|[2-8]\d{4}', null, [5, 7], []];

    protected const MOBILE = [
        '(?:5(?:4[0-5]|5[4-6])|6(?:[09]\d|3[02]|8[15-9])|(?:7\d|8[46-9])\d|999)\d{4}',
        '7715123',
        [7],
        [],
    ];

    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:2\d|3[0-8]|4[0-4]|50|6[09]|7[0-24-69]|8[05])\d{3}', '20123', [5], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})', '$1-$2', ['[2-4]|50|6[09]|7[0-24-69]|8[05]'], null, null, false],
        ['(\d{4})(\d{3})', '$1 $2', ['0'], null, null, false],
        ['(\d{3})(\d{4})', '$1 $2', ['[5-9]'], null, null, false],
    ];

    protected const TOLL_FREE = ['0800\d{3}', '0800222', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['55[0-37-9]\d{4}', '5510123', [7], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        5 => '/^(?=(?:(?:0800|(?:[5-8]\d\d|999)\d)\d{3}|[2-8]\d{4})$)(?:(?:(?:2\d|3[0-8]|4[0-4]|50|6[09]|7[0-24-69]|8[05])\d{3})$(*MARK:0))/',
        7 => '/^(?=(?:(?:0800|(?:[5-8]\d\d|999)\d)\d{3}|[2-8]\d{4})$)(?:(?:0800\d{3})$(*MARK:3)|(?:55[0-37-9]\d{4})$(*MARK:6)|(?:(?:5(?:4[0-5]|5[4-6])|6(?:[09]\d|3[02]|8[15-9])|(?:7\d|8[46-9])\d|999)\d{4})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[2-4]|50|6[09]|7[0-24-69]|8[05]))(?:(\d{2})(\d{3}))$(*MARK:0)|(?=(?:0))(?:(\d{4})(\d{3}))$(*MARK:1)|(?=(?:[5-9]))(?:(\d{3})(\d{4}))$(*MARK:2))/';

    protected ?string $internationalPrefix = '00';
}
