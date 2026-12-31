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
class PhoneNumberMetadata_LA extends PhoneMetadata
{
    protected const ID = 'LA';
    protected const COUNTRY_CODE = 856;
    protected const NATIONAL_PREFIX = '0';
    protected const GENERAL_DESC = ['(?:2\d|3)\d{8}|(?:[235-8]\d|41)\d{6}', null, [8, 9, 10], [6]];
    protected const MOBILE = ['208[78]\d{6}|(?:20[23579]|30)\d{7}', '2023123456', [9, 10], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:2[13]|[35-7][14]|41|8[1468])\d{6}', '21212862', [8], [6]];

    protected const NUMBER_FORMAT = [
        ['(\d{2})(\d{3})(\d{3})', '$1 $2 $3', ['2[13]|3[14]|[4-8]'], '0$1', null, false, '0$1 $2 $3'],
        ['(\d{2})(\d{2})(\d{2})(\d{3})', '$1 $2 $3 $4', ['3'], '0$1', null, false, '0$1 $2 $3 $4'],
        ['(\d{2})(\d{2})(\d{3})(\d{3})', '$1 $2 $3 $4', ['2'], '0$1', null, false, '0$1 $2 $3 $4'],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = [];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        8 => '/^(?=(?:(?:2\d|3)\d{8}|(?:[235-8]\d|41)\d{6})$)(?:(?:(?:2[13]|[35-7][14]|41|8[1468])\d{6})$(*MARK:0))/',
        '/^(?=(?:(?:2\d|3)\d{8}|(?:[235-8]\d|41)\d{6})$)(?:(?:208[78]\d{6}|(?:20[23579]|30)\d{7})$(*MARK:1))/',
        '/^(?=(?:(?:2\d|3)\d{8}|(?:[235-8]\d|41)\d{6})$)(?:(?:208[78]\d{6}|(?:20[23579]|30)\d{7})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?|(?=(?:2[13]|3[14]|[4-8]))(?:(\d{2})(\d{3})(\d{3}))$(*MARK:0)|(?=(?:3))(?:(\d{2})(\d{2})(\d{2})(\d{3}))$(*MARK:1)|(?=(?:2))(?:(\d{2})(\d{2})(\d{3})(\d{3}))$(*MARK:2))/';

    protected ?string $nationalPrefixForParsing = '0';
    protected ?string $internationalPrefix = '00';
}
