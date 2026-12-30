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
class PhoneNumberMetadata_MC extends PhoneMetadata
{
    protected const ID = 'MC';
    protected const COUNTRY_CODE = 377;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:[3489]|[67]\d)\d{7}', null, [8, 9], []];
    protected const MOBILE = ['4(?:[46]\d|5[1-9])\d{5}|(?:3|[67]\d)\d{7}', '612345678', [], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:870|9[2-47-9]\d)\d{5}', '99123456', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['80'], null, null, false],
        ['(\d{3})(\d{3})(\d{2})', '$1 $2 $3', ['8'], null, null, false],
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['4'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[39]'], null, null, false],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[67]'], '0$1', null, false, '0$1 $2 $3 $4 $5'],
    ];

    protected const TOLL_FREE = ['(?:800|90\d)\d{5}', '90123456', [8], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = ['8[07]0\d{5}', null, [8], []];

    protected const INTL_NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['4'], '0$1', null, false],
        ['(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4', ['[39]'], null, null, false],
        ['(\d)(\d{2})(\d{2})(\d{2})(\d{2})', '$1 $2 $3 $4 $5', ['[67]'], '0$1', null, false],
    ];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:[3489]|[67]\d)\d{7})$)(?:(?:(?:800|90\d)\d{5})$(*MARK:3)|(?=(?:(?:870|9[2-47-9]\d)\d{5})$)(?:4(?:[46]\d|5[1-9])\d{5}|(?:3|[67]\d)\d{7})$(*MARK:2)|(?:(?:870|9[2-47-9]\d)\d{5})$(*MARK:0)|(?:4(?:[46]\d|5[1-9])\d{5}|(?:3|[67]\d)\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:[3489]|[67]\d)\d{7})$)(?:(?:4(?:[46]\d|5[1-9])\d{5}|(?:3|[67]\d)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:80))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:0)|(?=(?:8))(?:(\d{3})(\d{3})(\d{2}))$(*MARK:1)|(?=(?:4))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:2)|(?=(?:[39]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:3)|(?=(?:[67]))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:4))/';
    protected const INTL_NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:4))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:[39]))(?:(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:1)|(?=(?:[67]))(?:(\d)(\d{2})(\d{2})(\d{2})(\d{2}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
