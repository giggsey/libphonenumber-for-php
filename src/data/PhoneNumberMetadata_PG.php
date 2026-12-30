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
class PhoneNumberMetadata_PG extends PhoneMetadata
{
    protected const ID = 'PG';
    protected const COUNTRY_CODE = 675;
    protected const GENERAL_DESC = ['(?:180|[78]\d{3})\d{4}|(?:[2-589]\d|64)\d{5}', null, [7, 8], []];
    protected const MOBILE = ['(?:7\d|8[1-58])\d{6}', '70123456', [8], []];
    protected const PREMIUM_RATE = [];
    protected const FIXED_LINE = ['(?:(?:3[0-2]|4[257]|5[34]|9[78])\d|64[1-9]|85[02-46-9])\d{4}', '3123456', [7], []];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['18|[2-69]|85[02-46-9]'], null, null, false],
        ['(\d{4})(\d{4})', '$1 $2', ['[78]'], null, null, false],
    ];

    protected const TOLL_FREE = ['180\d{4}', '1801234', [7], []];
    protected const SHARED_COST = [];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = ['2(?:0[0-7]|7[568])\d{4}', '2751234', [7], []];
    protected const PAGER = ['27[01]\d{4}', '2700123', [7], []];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:180|[78]\d{3})\d{4}|(?:[2-589]\d|64)\d{5})$)(?:(?:180\d{4})$(*MARK:3)|(?:2(?:0[0-7]|7[568])\d{4})$(*MARK:6)|(?:27[01]\d{4})$(*MARK:8)|(?:(?:(?:3[0-2]|4[257]|5[34]|9[78])\d|64[1-9]|85[02-46-9])\d{4})$(*MARK:0))/',
        '/^(?=(?:(?:180|[78]\d{3})\d{4}|(?:[2-589]\d|64)\d{5})$)(?:(?:(?:7\d|8[1-58])\d{6})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:18|[2-69]|85[02-46-9]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:[78]))(?:(\d{4})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00|140[1-3]';
    protected ?string $preferredInternationalPrefix = '00';
}
