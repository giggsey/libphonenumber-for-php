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
class PhoneNumberMetadata_GT extends PhoneMetadata
{
    protected const ID = 'GT';
    protected const COUNTRY_CODE = 502;
    protected const GENERAL_DESC = ['80\d{6}|(?:1\d{3}|[2-7])\d{7}', null, [8, 11], []];
    protected const MOBILE = ['(?:[3-5]\d\d|80[0-4])\d{5}', '51234567', [8], []];
    protected const PREMIUM_RATE = ['19\d{9}', '19001112222', [11], []];
    protected const FIXED_LINE = ['[267][2-9]\d{6}', '22456789', [8], []];

    protected const NUMBER_FORMAT = [
        ['(\d{4})(\d{4})', '$1 $2', ['[2-8]'], null, null, false],
        ['(\d{4})(\d{3})(\d{4})', '$1 $2 $3', ['1'], null, null, false],
    ];

    protected const TOLL_FREE = ['18[01]\d{8}', '18001112222', [11], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:80\d{6}|(?:1\d{3}|[2-7])\d{7})$)(?:(?=(?:[267][2-9]\d{6})$)(?:(?:[3-5]\d\d|80[0-4])\d{5})$(*MARK:2)|(?:[267][2-9]\d{6})$(*MARK:0)|(?:(?:[3-5]\d\d|80[0-4])\d{5})$(*MARK:1))/',
        11 => '/^(?=(?:80\d{6}|(?:1\d{3}|[2-7])\d{7})$)(?:(?:19\d{9})$(*MARK:4)|(?:18[01]\d{8})$(*MARK:3))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:[2-8]))(?:(\d{4})(\d{4}))$(*MARK:0)|(?=(?:1))(?:(\d{4})(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
}
