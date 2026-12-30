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
class PhoneNumberMetadata_CW extends PhoneMetadata
{
    protected const ID = 'CW';
    protected const COUNTRY_CODE = 599;
    protected const LEADING_DIGITS = '[69]';
    protected const GENERAL_DESC = ['(?:[34]1|60|(?:7|9\d)\d)\d{5}', null, [7, 8], []];
    protected const MOBILE = ['953[01]\d{4}|9(?:5[12467]|6[5-9])\d{5}', '95181234', [], []];
    protected const PREMIUM_RATE = [];

    protected const FIXED_LINE = [
        '9(?:4(?:3[0-5]|4[14]|6\d)|50\d|7(?:2[014]|3[02-9]|4[4-9]|6[357]|77|8[7-9])|8(?:3[39]|[46]\d|7[01]|8[57-9]))\d{4}',
        '94351234',
        [],
        [],
    ];

    protected const NUMBER_FORMAT = [
        ['(\d{3})(\d{4})', '$1 $2', ['[3467]'], null, null, false],
        ['(\d)(\d{3})(\d{4})', '$1 $2 $3', ['9[4-8]'], null, null, false],
    ];

    protected const TOLL_FREE = [];
    protected const SHARED_COST = ['60[0-2]\d{4}', '6001234', [7], []];
    protected const PERSONAL_NUMBER = [];
    protected const VOIP = [];
    protected const PAGER = ['955\d{5}', '95581234', [8], []];
    protected const UAN = [];
    protected const VOICEMAIL = [];
    protected const NO_INTERNATIONAL_DIALLING = [];

    protected const NUMBER_TYPE_PATTERNS = [
        7 => '/^(?=(?:(?:[34]1|60|(?:7|9\d)\d)\d{5})$)(?:(?:60[0-2]\d{4})$(*MARK:5)|(?=(?:9(?:4(?:3[0-5]|4[14]|6\d)|50\d|7(?:2[014]|3[02-9]|4[4-9]|6[357]|77|8[7-9])|8(?:3[39]|[46]\d|7[01]|8[57-9]))\d{4})$)(?:953[01]\d{4}|9(?:5[12467]|6[5-9])\d{5})$(*MARK:2)|(?:9(?:4(?:3[0-5]|4[14]|6\d)|50\d|7(?:2[014]|3[02-9]|4[4-9]|6[357]|77|8[7-9])|8(?:3[39]|[46]\d|7[01]|8[57-9]))\d{4})$(*MARK:0)|(?:953[01]\d{4}|9(?:5[12467]|6[5-9])\d{5})$(*MARK:1))/',
        '/^(?=(?:(?:[34]1|60|(?:7|9\d)\d)\d{5})$)(?:(?:955\d{5})$(*MARK:8)|(?=(?:9(?:4(?:3[0-5]|4[14]|6\d)|50\d|7(?:2[014]|3[02-9]|4[4-9]|6[357]|77|8[7-9])|8(?:3[39]|[46]\d|7[01]|8[57-9]))\d{4})$)(?:953[01]\d{4}|9(?:5[12467]|6[5-9])\d{5})$(*MARK:2)|(?:9(?:4(?:3[0-5]|4[14]|6\d)|50\d|7(?:2[014]|3[02-9]|4[4-9]|6[357]|77|8[7-9])|8(?:3[39]|[46]\d|7[01]|8[57-9]))\d{4})$(*MARK:0)|(?:953[01]\d{4}|9(?:5[12467]|6[5-9])\d{5})$(*MARK:1))/',
    ];

    protected const NUMBER_FORMAT_CHOICE = '/^(?:(?=(?:[3467]))(?:(\d{3})(\d{4}))$(*MARK:0)|(?=(?:9[4-8]))(?:(\d)(\d{3})(\d{4}))$(*MARK:1))/';

    protected ?string $internationalPrefix = '00';
    protected bool $mainCountryForCode = true;
}
