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
class PhoneNumberMetadata_TZ extends PhoneMetadata
{
    protected const ID = 'TZ';
    protected const COUNTRY_CODE = 255;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[25-8]\d|41|90)\d{7}', null, [9], []];
    protected const MOBILE = ['(?:6[0-35-9]|7\d)\d{7}', '621234567', [], []];
    protected const PREMIUM_RATE = ['90\d{7}', '900123456', [], []];
    protected const FIXED_LINE = ['2[2-8]\d{7}', '222345678', [], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{2})(\d{4})', '$1 $2 $3', ['[89]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{3})(\d{4})', '$1 $2 $3', ['[24]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{7})', '$1 $2', ['5'], null, null, false],
        ['(\d{3})(\d{3})(\d{3})', '$1 $2 $3', ['[67]'], '0$1', null, false, '0$1 $2 $3'],
    ];

    protected const TOLL_FREE = ['80[08]\d{6}', '800123456', [], []];
    protected const SHARED_COST = ['8(?:40|6[01])\d{6}', '840123456', [], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['41\d{7}', '412345678', [], []];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['(?:8(?:[04]0|6[01])|90\d)\d{6}', null, [], []];

    protected const NUMBER_TYPE_PATTERNS = [
        9 => '/^(?=(?:(?:[25-8]\d|41|90)\d{7})$)(?:(?:90\d{7})$(*MARK:4)|(?:80[08]\d{6})$(*MARK:3)|(?:8(?:40|6[01])\d{6})$(*MARK:5)|(?:41\d{7})$(*MARK:6)|(?=(?:2[2-8]\d{7})$)(?:(?:6[0-35-9]|7\d)\d{7})$(*MARK:2)|(?:2[2-8]\d{7})$(*MARK:0)|(?:(?:6[0-35-9]|7\d)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[89]))(?:(\d{3})(\d{2})(\d{4}))$(*MARK:0)|(?=(?:[24]))(?:(\d{2})(\d{3})(\d{4}))$(*MARK:1)|(?=(?:5))(?:(\d{2})(\d{7}))$(*MARK:2)|(?=(?:[67]))(?:(\d{3})(\d{3})(\d{3}))$(*MARK:3))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00[056]';
}
